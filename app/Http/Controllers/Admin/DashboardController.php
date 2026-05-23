<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Booking;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Payment;
use App\Models\ActivityLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $car_count = Car::count();
        $booking_count = Booking::count();
        $blog_count = Blog::count();
        $contact_count = Contact::count();

        // Kondisi kendaraan realtime
        $rented_cars = Car::where('status', 'disewa')->count();
        $available_cars = Car::where('status', 'tersedia')->count();
        $service_cars = Car::where('status', 'servis')->count();

        // Total pendapatan dari seluruh pembayaran yang berhasil
        $total_revenue = Payment::sum('amount');

        // Pengingat pajak: pajak habis dalam 30 hari ke depan atau sudah lewat
        $tax_reminders = Car::whereNotNull('tanggal_pajak')
            ->where('tanggal_pajak', '<=', now()->addDays(30))
            ->orderBy('tanggal_pajak', 'asc')
            ->get();

        // Servis reminder: servis jatuh tempo (mobil berstatus servis)
        $service_reminders = Car::where('status', 'servis')->get();

        // Kendaraan telat: sewa aktif (aktif) tapi tanggal kembali sudah lewat hari ini
        $late_vehicles = Booking::with(['car', 'customer'])
            ->where('status', 'aktif')
            ->where('end_date', '<', now()->toDateString())
            ->get();

        // Pembayaran belum lunas: transaksi bukan batal, sisa bayar > 0
        $unpaid_bookings = Booking::with(['car', 'customer'])
            ->where('status', '!=', 'dibatalkan')
            ->whereIn('payment_status', ['belum lunas', 'dp'])
            ->get();

        // 5 Transaksi rental terbaru
        $recent_bookings = Booking::with(['car', 'customer'])->latest()->take(5)->get();

        // Data Grafik Bulanan (6 bulan terakhir) untuk Chart.js
        $chart_labels = [];
        $chart_data = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chart_labels[] = $month->format('M Y');
            
            $monthly_revenue = Payment::whereMonth('payment_date', $month->month)
                ->whereYear('payment_date', $month->year)
                ->sum('amount');
            $chart_data[] = $monthly_revenue;
        }

        return view('admin.dashboard', compact(
            'car_count',
            'booking_count',
            'blog_count',
            'contact_count',
            'rented_cars',
            'available_cars',
            'service_cars',
            'total_revenue',
            'tax_reminders',
            'service_reminders',
            'late_vehicles',
            'unpaid_bookings',
            'recent_bookings',
            'chart_labels',
            'chart_data'
        ));
    }

    public function activityLogs()
    {
        $logs = ActivityLog::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.activity-logs.index', compact('logs'));
    }
}