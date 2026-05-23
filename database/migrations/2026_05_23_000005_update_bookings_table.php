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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('nama_lengkap')->nullable()->change();
            $table->string('alamat_lengkap')->nullable()->change();
            $table->string('nomer_wa')->nullable()->change();

            $table->string('booking_code')->nullable()->unique()->after('id');
            $table->foreignId('customer_id')->nullable()->after('car_id')->constrained('customers')->onDelete('set null');
            $table->foreignId('driver_id')->nullable()->after('customer_id')->constrained('drivers')->onDelete('set null');
            
            $table->date('start_date')->nullable()->after('driver_id');
            $table->date('end_date')->nullable()->after('start_date');
            
            $table->enum('type', ['lepas kunci', 'dengan sopir'])->default('lepas kunci')->after('end_date');
            $table->decimal('dp', 15, 2)->default(0)->after('type');
            $table->decimal('diskon', 15, 2)->default(0)->after('dp');
            $table->decimal('total_price', 15, 2)->default(0)->after('diskon');
            $table->integer('duration_days')->default(0)->after('total_price');
            $table->text('catatan')->nullable()->after('duration_days');
            
            $table->string('status')->default('booking')->after('catatan'); // booking, aktif, selesai, dibatalkan
            
            $table->integer('kilometer_awal')->default(0)->after('status');
            $table->integer('kilometer_akhir')->nullable()->after('kilometer_awal');
            $table->string('kondisi_kembali_foto')->nullable()->after('kilometer_akhir');
            $table->string('bbm_kembali')->nullable()->after('kondisi_kembali_foto');
            
            $table->decimal('denda_telat_akhir', 15, 2)->default(0)->after('bbm_kembali');
            $table->decimal('denda_kerusakan_akhir', 15, 2)->default(0)->after('denda_telat_akhir');
            $table->decimal('denda_total', 15, 2)->default(0)->after('denda_kerusakan_akhir');
            
            $table->decimal('final_total', 15, 2)->default(0)->after('denda_total');
            $table->string('payment_status')->default('belum lunas')->after('final_total'); // belum lunas, dp, lunas
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('nama_lengkap')->nullable(false)->change();
            $table->string('alamat_lengkap')->nullable(false)->change();
            $table->string('nomer_wa')->nullable(false)->change();

            $table->dropForeign(['customer_id']);
            $table->dropForeign(['driver_id']);
            
            $table->dropColumn([
                'booking_code', 'customer_id', 'driver_id', 
                'start_date', 'end_date', 'type', 'dp', 
                'diskon', 'total_price', 'duration_days', 'catatan', 
                'status', 'kilometer_awal', 'kilometer_akhir', 
                'kondisi_kembali_foto', 'bbm_kembali', 
                'denda_telat_akhir', 'denda_kerusakan_akhir', 'denda_total', 
                'final_total', 'payment_status'
            ]);
        });
    }
};
