<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Booking;
use App\Models\Blog;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil jumlah data untuk ditampilkan di kartu dashboard
        $car_count = Car::count();
        $booking_count = Booking::count();
        $blog_count = Blog::count();
        $contact_count = Contact::count();

        // Mengambil 5 booking terbaru untuk tabel ringkasan
        $recent_bookings = Booking::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'car_count',
            'booking_count',
            'blog_count',
            'contact_count',
            'recent_bookings'
        ));
    }
}