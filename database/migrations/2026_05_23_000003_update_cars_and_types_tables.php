<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('types', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('nama');
            $table->string('color')->nullable()->after('icon');
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->string('plat_nomor')->nullable()->after('nama_mobil');
            $table->string('merk')->nullable()->after('plat_nomor');
            $table->integer('tahun')->nullable()->after('merk');
            $table->string('warna')->nullable()->after('tahun');
            $table->decimal('denda_telat', 15, 2)->default(0)->after('price');
            $table->string('bbm')->nullable()->after('denda_telat');
            $table->enum('transmisi', ['manual', 'automatic'])->default('manual')->after('bbm');
            $table->string('no_rangka')->nullable()->after('transmisi');
            $table->string('no_mesin')->nullable()->after('no_rangka');
            $table->date('tanggal_pajak')->nullable()->after('no_mesin');
            
            // Mengubah tipe kolom status menjadi string
            $table->string('status')->default('tersedia')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('types', function (Blueprint $table) {
            $table->dropColumn(['icon', 'color']);
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn([
                'plat_nomor', 'merk', 'tahun', 'warna', 
                'denda_telat', 'bbm', 'transmisi', 
                'no_rangka', 'no_mesin', 'tanggal_pajak'
            ]);
            $table->integer('status')->nullable()->change();
        });
    }
};
