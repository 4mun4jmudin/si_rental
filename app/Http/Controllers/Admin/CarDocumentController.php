<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarDocument;
use App\Models\Car;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CarDocumentController extends Controller
{
    public function index(Request $request)
    {
        // Auto check for expired documents and update their status
        $expiredDocs = CarDocument::where('status', 'aktif')
            ->whereNotNull('tanggal_kadaluarsa')
            ->where('tanggal_kadaluarsa', '<', Carbon::today())
            ->get();

        foreach ($expiredDocs as $doc) {
            $doc->update(['status' => 'expired']);
            ActivityLog::log('SYSTEM_UPDATE', "Dokumen {$doc->nama_dokumen} (No: {$doc->nomor_dokumen}) untuk mobil {$doc->car->nama_mobil} otomatis ditandai Expired.");
        }

        $query = CarDocument::with('car');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_dokumen', 'like', "%{$search}%")
                  ->orWhere('nomor_dokumen', 'like', "%{$search}%")
                  ->orWhereHas('car', function($qCar) use ($search) {
                      $qCar->where('nama_mobil', 'like', "%{$search}%")
                           ->orWhere('plat_nomor', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $documents = $query->latest()->paginate(10);

        return view('admin.car_documents.index', compact('documents'));
    }

    public function create()
    {
        $cars = Car::get(['id', 'nama_mobil', 'plat_nomor']);
        return view('admin.car_documents.create', compact('cars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'nama_dokumen' => 'required|string|max:255',
            'nomor_dokumen' => 'required|string|max:255',
            'tanggal_terbit' => 'nullable|date',
            'tanggal_kadaluarsa' => 'nullable|date',
            'file_dokumen' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:4096',
            'keterangan' => 'nullable|string',
        ]);

        $data = $request->except('file_dokumen');

        if ($request->hasFile('file_dokumen')) {
            $data['file_dokumen'] = $request->file('file_dokumen')->store('assets/documents', 'public');
        }

        // Auto determine status
        if ($request->filled('tanggal_kadaluarsa')) {
            $kadaluarsa = Carbon::parse($request->tanggal_kadaluarsa);
            $data['status'] = $kadaluarsa->isPast() ? 'expired' : 'aktif';
        } else {
            $data['status'] = 'aktif';
        }

        $document = CarDocument::create($data);
        $car = Car::find($request->car_id);

        ActivityLog::log('CREATE_DOCUMENT', "Menambahkan dokumen {$document->nama_dokumen} (No: {$document->nomor_dokumen}) untuk mobil {$car->nama_mobil}");

        return redirect()->route('admin.car_documents.index')->with([
            'message' => 'Dokumen kendaraan berhasil ditambahkan',
            'alert-type' => 'success'
        ]);
    }

    public function edit(CarDocument $carDocument)
    {
        $cars = Car::get(['id', 'nama_mobil', 'plat_nomor']);
        return view('admin.car_documents.edit', compact('carDocument', 'cars'));
    }

    public function update(Request $request, CarDocument $carDocument)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'nama_dokumen' => 'required|string|max:255',
            'nomor_dokumen' => 'required|string|max:255',
            'tanggal_terbit' => 'nullable|date',
            'tanggal_kadaluarsa' => 'nullable|date',
            'file_dokumen' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:4096',
            'keterangan' => 'nullable|string',
        ]);

        $data = $request->except('file_dokumen');

        if ($request->hasFile('file_dokumen')) {
            if ($carDocument->file_dokumen) {
                Storage::disk('public')->delete($carDocument->file_dokumen);
            }
            $data['file_dokumen'] = $request->file('file_dokumen')->store('assets/documents', 'public');
        }

        // Auto determine status
        if ($request->filled('tanggal_kadaluarsa')) {
            $kadaluarsa = Carbon::parse($request->tanggal_kadaluarsa);
            $data['status'] = $kadaluarsa->isPast() ? 'expired' : 'aktif';
        } else {
            $data['status'] = 'aktif';
        }

        $carDocument->update($data);
        $car = Car::find($request->car_id);

        ActivityLog::log('UPDATE_DOCUMENT', "Memperbarui dokumen {$carDocument->nama_dokumen} untuk mobil {$car->nama_mobil}");

        return redirect()->route('admin.car_documents.index')->with([
            'message' => 'Dokumen kendaraan berhasil diperbarui',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(CarDocument $carDocument)
    {
        $car = $carDocument->car;

        if ($carDocument->file_dokumen) {
            Storage::disk('public')->delete($carDocument->file_dokumen);
        }

        ActivityLog::log('DELETE_DOCUMENT', "Menghapus dokumen {$carDocument->nama_dokumen} (No: {$carDocument->nomor_dokumen}) mobil {$car->nama_mobil}");

        $carDocument->delete();

        return redirect()->route('admin.car_documents.index')->with([
            'message' => 'Dokumen kendaraan berhasil dihapus',
            'alert-type' => 'success'
        ]);
    }
}
