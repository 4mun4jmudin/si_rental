# 🚗 Rental-Ku - Sistem Manajemen Rental Mobil Premium

**Rental-Ku** adalah aplikasi web sistem informasi manajemen rental mobil berbasis **Laravel 10** yang dirancang dengan antarmuka UI/UX premium, dinamis, dan responsif. Aplikasi ini memudahkan pemilik bisnis rental mobil untuk mengelola armada kendaraan, memantau transaksi sewa, menganalisis statistik keuangan, dan mengatur pengingat operasional secara efisien baik dalam mode Terang (Light) maupun Gelap (Dark).

---

## ✨ Fitur Unggulan

*   **📊 Dashboard Analitik Premium:** Visualisasi data real-time dengan grafik pendapatan interaktif (Area Chart) dan status kendaraan (Donut Chart) berbasis **ApexCharts**.
*   **🌓 Dark Mode Dinamis:** Peralihan tema gelap/terang secara instan melalui navbar atas dengan sinkronisasi otomatis pada semua elemen UI, termasuk skema warna grafik ApexCharts.
*   **🚗 Manajemen Armada (Fleet Management):** Kelola data mobil, kategori/tipe mobil, nomor polisi, harga sewa, serta status operasional secara detail (Tersedia, Disewa, Servis, Booking).
*   **📝 Manajemen Rental & Pelanggan:** Pencatatan data customer, transaksi rental, durasi sewa, kalkulasi biaya otomatis, dan status pembayaran.
*   **⏰ Pengingat Pintar (Smart Reminders):** Notifikasi otomatis untuk jatuh tempo pajak kendaraan, perpanjangan STNK, dan jadwal servis rutin.
*   **💰 Ringkasan Keuangan Modern:** Laporan terperinci mengenai total pemasukan, perkiraan pengeluaran, profit kotor/bersih, dan persentase margin keuntungan bisnis.
*   **📱 UI/UX Responsif & Elegan:** Desain modern menggunakan font **Inter**, tata letak flexbox yang rapi, scrollbar kustom yang halus, serta sidebar navigasi yang terisolasi (*independent scrolling*).

---

## 🛠️ Teknologi yang Digunakan

*   **Backend:** Laravel 10 (PHP >= 8.1)
*   **Frontend:** Blade Templating Engine, Bootstrap 4, AdminLTE 3 (Customized Premium Layout), Vanilla CSS Variables & Custom CSS
*   **Visualisasi Data:** ApexCharts JS
*   **Asset Bundler:** Vite
*   **Database:** MySQL / MariaDB
*   **Icon Pack:** Font Awesome 5 & 6

---

## 🚀 Panduan Instalasi Lengkap (Dari Nol)

Ikuti langkah-langkah berikut untuk memasang dan menjalankan sistem **Rental-Ku** di komputer lokal Anda:

### 1. Prasyarat Sistem (Prerequisites)
Pastikan komputer Anda sudah terinstal perangkat lunak berikut:
*   [PHP >= 8.1](https://www.php.net/downloads.php)
*   [Composer](https://getcomposer.org/)
*   [Node.js (LTS) & NPM](https://nodejs.org/)
*   [MySQL / MariaDB](https://www.mysql.com/) (Bisa menggunakan XAMPP, Laragon, atau MySQL installer mandiri)
*   [Git](https://git-scm.com/)

### 2. Clone Repository
Buka terminal (Command Prompt/Git Bash) Anda, lalu jalankan perintah berikut untuk mengunduh proyek:
```bash
git clone https://github.com/abdulaziz-m5u/rental-mobil-laravel.git rental-ku
```
Masuk ke dalam folder direktori proyek:
```bash
cd rental-ku
```

### 3. Install Dependensi PHP
Unduh seluruh library backend PHP yang diperlukan menggunakan Composer:
```bash
composer install
```

### 4. Install Dependensi Frontend
Unduh library frontend JavaScript dan package pendukung lainnya menggunakan NPM:
```bash
npm install
```

### 5. Konfigurasi File Environment (`.env`)
Salin file konfigurasi default `.env.example` menjadi `.env`:
*   **Windows (Command Prompt):**
    ```cmd
    copy .env.example .env
    ```
*   **Windows (PowerShell) / Linux / macOS:**
    ```bash
    cp .env.example .env
    ```

Buka file `.env` yang baru dibuat menggunakan kode editor Anda (misal VS Code), lalu sesuaikan konfigurasi database Anda pada baris berikut:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rental_ku   # Buat database kosong dengan nama ini di MySQL Anda
DB_USERNAME=root        # Username database Anda
DB_PASSWORD=            # Password database Anda (kosongkan jika menggunakan XAMPP/Laragon default)
```

### 6. Generate Application Key
Jalankan perintah ini untuk membuat *security key* aplikasi Laravel Anda:
```bash
php artisan key:generate
```

### 7. Jalankan Migrasi & Seeding Database
Buat seluruh tabel database yang diperlukan sekaligus mengisi data awal (*dummy/seeder* untuk akun admin):
```bash
php artisan migrate:fresh --seed
```

### 8. Konfigurasi Link Penyimpanan File (Storage Link)
Hubungkan folder penyimpanan file internal Laravel ke folder publik agar gambar mobil dapat diakses oleh browser:
```bash
php artisan storage:link
```

### 9. Compile Asset Frontend
Jalankan proses bundling asset CSS dan JS menggunakan Vite:
```bash
npm run build
```

---

## 🏃 Menjalankan Aplikasi Secara Lokal

Untuk menjalankan aplikasi dalam mode pengembangan lokal, buka **dua jendela terminal terpisah** di direktori proyek Anda dan jalankan perintah berikut:

1.  **Terminal 1 (Jalankan Web Server Laravel):**
    ```bash
    php artisan serve
    ```
    Aplikasi akan berjalan di alamat: [http://127.0.0.1:8000](http://127.0.0.1:8000)

2.  **Terminal 2 (Jalankan Vite Dev Server):**
    ```bash
    npm run dev
    ```
    *Vite berguna untuk melakukan auto-reload instan (Hot Module Replacement) setiap kali ada perubahan pada file CSS/JS.*

---

## 🔑 Informasi Akun Akses Default

Setelah database berhasil di-seed, gunakan akun berikut untuk masuk ke halaman Dashboard Admin:

*   **Halaman Login:** [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)
*   **Email:** `admin@admin.com`
*   **Password:** `123`

---

## 📂 Struktur Utama Proyek

*   `app/Http/Controllers/Admin` - Controller untuk fungsionalitas panel Admin.
*   `database/migrations` - Skema struktur tabel database sistem.
*   `database/seeders` - Data bawaan awal (Data Mobil, User Admin, Tipe Mobil).
*   `resources/views/admin` - Halaman tampilan panel admin dashboard & modul rental.
*   `resources/views/layouts` - Layout global sistem (Navigasi, Sidebar, Footer, Dark Mode Toggle).
*   `resources/views/frontend` - Landing page & daftar mobil untuk pengunjung umum.
*   `routes/web.php` - Daftar routing URL aplikasi.
