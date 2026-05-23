<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    public function index()
    {
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $files = File::files($backupDir);
        $backups = [];
        foreach ($files as $file) {
            $backups[] = [
                'filename' => $file->getFilename(),
                'size' => number_format($file->getSize() / 1024, 2) . ' KB',
                'created_at' => date('d M Y H:i:s', $file->getMTime()),
            ];
        }

        // Sort descending by date
        usort($backups, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        return view('admin.backups.index', compact('backups'));
    }

    public function run()
    {
        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $keyName = 'Tables_in_' . $dbName;
        
        $sqlDump = "-- Rental KU SQL Database Backup\n";
        $sqlDump .= "-- Created at " . now()->toDateTimeString() . "\n\n";
        $sqlDump .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $tableName = $table->$keyName;
            
            // 1. Create table structure
            $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
            $sqlDump .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $sqlDump .= $createTable[0]->{'Create Table'} . ";\n\n";

            // 2. Dump data
            $rows = DB::table($tableName)->get();
            if ($rows->count() > 0) {
                $sqlDump .= "INSERT INTO `{$tableName}` VALUES \n";
                $insertRows = [];
                foreach ($rows as $row) {
                    $values = array_map(function($val) {
                        if (is_null($val)) return 'NULL';
                        return "'" . addslashes($val) . "'";
                    }, (array)$row);
                    $insertRows[] = "(" . implode(', ', $values) . ")";
                }
                $sqlDump .= implode(",\n", $insertRows) . ";\n\n";
            }
        }

        $sqlDump .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $filename = 'backup_' . date('Ymd_His') . '.sql';
        File::put($backupDir . '/' . $filename, $sqlDump);

        ActivityLog::log('DATABASE_BACKUP', "Mencadangkan database: {$filename}");

        return redirect()->route('admin.backup.index')->with([
            'message' => 'Pencadangan database berhasil dibuat!',
            'alert-type' => 'success'
        ]);
    }

    public function download($filename)
    {
        $path = storage_path('app/backups/' . $filename);
        if (File::exists($path)) {
            ActivityLog::log('DATABASE_DOWNLOAD', "Mengunduh cadangan database: {$filename}");
            return response()->download($path);
        }
        
        return redirect()->back()->with([
            'message' => 'Berkas cadangan tidak ditemukan.',
            'alert-type' => 'danger'
        ]);
    }
}
