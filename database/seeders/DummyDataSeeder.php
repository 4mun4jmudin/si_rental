<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Type;
use App\Models\Car;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Promo;
use App\Models\Banner;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Categories (Types)
        $mobil = Type::create(['nama' => 'Mobil', 'icon' => 'fa-car', 'color' => 'primary']);
        $motor = Type::create(['nama' => 'Motor', 'icon' => 'fa-motorcycle', 'color' => 'success']);
        $pickup = Type::create(['nama' => 'Pickup', 'icon' => 'fa-truck', 'color' => 'warning']);
        $elf = Type::create(['nama' => 'Elf', 'icon' => 'fa-bus', 'color' => 'danger']);

        // 2. Seed Customers
        $c1 = Customer::create([
            'name' => 'Ahmad Fauzi',
            'nik' => '3273012345670001',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 45, Bandung',
            'rating' => 'baik',
            'late_count' => 0
        ]);

        $c2 = Customer::create([
            'name' => 'Budi Santoso',
            'nik' => '3273012345670002',
            'phone' => '082345678901',
            'address' => 'Jl. Dago No. 102, Bandung',
            'rating' => 'normal',
            'late_count' => 2
        ]);

        $c3 = Customer::create([
            'name' => 'Citra Lestari',
            'nik' => '3273012345670003',
            'phone' => '083456789012',
            'address' => 'Jl. Cihampelas No. 15, Bandung',
            'rating' => 'risiko tinggi',
            'late_count' => 5,
            'is_blacklisted' => true
        ]);

        // 3. Seed Drivers
        $d1 = Driver::create([
            'name' => 'Dadang Supriatna',
            'phone' => '081299887766',
            'sim_number' => 'SIM-998877-A',
            'daily_rate' => 150000,
            'is_available' => true
        ]);

        $d2 = Driver::create([
            'name' => 'Eko Prasetyo',
            'phone' => '081299887755',
            'sim_number' => 'SIM-998855-A',
            'daily_rate' => 150000,
            'is_available' => true
        ]);

        // 4. Seed Cars
        Car::create([
            'nama_mobil' => 'Toyota Avanza',
            'slug' => 'toyota-avanza',
            'type_id' => $mobil->id,
            'plat_nomor' => 'D 1234 ABC',
            'merk' => 'Toyota',
            'tahun' => 2022,
            'warna' => 'Hitam Metalik',
            'price' => 350000,
            'denda_telat' => 50000,
            'bbm' => 'Pertalite',
            'transmisi' => 'manual',
            'penumpang' => 7,
            'pintu' => 4,
            'no_rangka' => 'MHK1234567890AB',
            'no_mesin' => '2NR-123456',
            'tanggal_pajak' => now()->addDays(20)->toDateString(),
            'status' => 'tersedia',
            'image' => 'cars/images/default.jpg',
            'description' => 'Armada Toyota Avanza manual yang sangat irit, AC dingin double blower, charger port, audio mantap, sangat nyaman untuk keluarga.'
        ]);

        Car::create([
            'nama_mobil' => 'Honda Brio',
            'slug' => 'honda-brio',
            'type_id' => $mobil->id,
            'plat_nomor' => 'D 5678 XYZ',
            'merk' => 'Honda',
            'tahun' => 2023,
            'warna' => 'Merah',
            'price' => 300000,
            'denda_telat' => 50000,
            'bbm' => 'Pertamax',
            'transmisi' => 'automatic',
            'penumpang' => 5,
            'pintu' => 4,
            'no_rangka' => 'MHK8877665544CD',
            'no_mesin' => 'L15-887766',
            'tanggal_pajak' => now()->addDays(5)->toDateString(),
            'status' => 'tersedia',
            'image' => 'cars/images/default.jpg',
            'description' => 'Honda Brio Matic lincah untuk jalanan perkotaan, AC digital dingin, head unit layar sentuh, parkir sangat mudah.'
        ]);

        Car::create([
            'nama_mobil' => 'Mitsubishi Pajero Sport',
            'slug' => 'mitsubishi-pajero-sport',
            'type_id' => $mobil->id,
            'plat_nomor' => 'D 9999 SUV',
            'merk' => 'Mitsubishi',
            'tahun' => 2021,
            'warna' => 'Abu-Abu',
            'price' => 800000,
            'denda_telat' => 100000,
            'bbm' => 'Solar',
            'transmisi' => 'automatic',
            'penumpang' => 7,
            'pintu' => 4,
            'no_rangka' => 'MHK9988776655EF',
            'no_mesin' => '4D56-998877',
            'tanggal_pajak' => now()->subDays(2)->toDateString(), // Overdue pajak
            'status' => 'tersedia',
            'image' => 'cars/images/default.jpg',
            'description' => 'SUV Gagah Mitsubishi Pajero Sport automatic diesel. Sangat tangguh untuk segala medan jalan, sunroof aktif, kabin premium senyap.'
        ]);

        // 5. Seed Promos
        Promo::create([
            'code' => 'SEWAMURAH',
            'name' => 'Promo Awal Sewa Murah',
            'discount_type' => 'fixed',
            'discount_value' => 25000,
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->endOfMonth()->toDateString(),
            'is_active' => true
        ]);

        Promo::create([
            'code' => 'DISCOUNT10',
            'name' => 'Promo Diskon 10 Persen',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->endOfMonth()->toDateString(),
            'is_active' => true
        ]);

        // 6. Seed Banners
        Banner::create([
            'image' => 'assets/banners/slide1.jpg',
            'title' => 'Sewa Lepas Kunci Berkualitas',
            'subtitle' => 'Pilihan armada lengkap dengan harga sangat bersaing',
            'link' => '/daftar-mobil',
            'is_active' => true
        ]);
    }
}
