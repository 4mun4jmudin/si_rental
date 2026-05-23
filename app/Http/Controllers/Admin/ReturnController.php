<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        // Rental yang aktif (belum selesai dikembalikan)
        $query = Booking::with(['car', 'customer'])
            ->whereIn('status', ['booking', 'aktif']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($qCust) use ($search) {
                      $qCust->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $active_rentals = $query->latest()->paginate(10);

        return view('admin.returns.index', compact('active_rentals'));
    }

    public function create(Booking $booking)
    {
        $booking->load(['car', 'customer']);
        return view('admin.returns.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        $request->validate([
            'kilometer_akhir' => 'required|integer|min:' . $booking->kilometer_awal,
            'bbm_kembali' => 'required|string',
            'denda_kerusakan_akhir' => 'nullable|numeric|min:0',
            'kondisi_kembali_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'return_date' => 'required|date',
        ]);

        // Catat detail pengembalian
        $booking->kilometer_akhir = $request->kilometer_akhir;
        $booking->bbm_kembali = $request->bbm_kembali;
        $booking->denda_kerusakan_akhir = $request->denda_kerusakan_akhir ?? 0;
        
        if ($request->hasFile('kondisi_kembali_foto')) {
            $booking->kondisi_kembali_foto = $request->file('kondisi_kembali_foto')->store('assets/returns', 'public');
        }

        // Kalkulasi denda telat & perbarui final_total secara otomatis
        $booking->calculateLateFine($request->return_date);
        
        // Ubah status rental menjadi selesai
        $booking->status = 'selesai';
        
        // Ubah status mobil menjadi tersedia lagi
        if ($booking->car) {
            $booking->car->update(['status' => 'tersedia']);
        }

        // Ubah status sopir menjadi tersedia lagi
        if ($booking->driver) {
            $booking->driver->update(['is_available' => true]);
        }

        $booking->save();

        ActivityLog::log('RETURN_VEHICLE', "Pengembalian armada sewa {$booking->booking_code}. Mobil: {$booking->car->nama_mobil}. Plat: {$booking->car->plat_nomor}. Total denda: Rp " . number_format($booking->denda_total, 2));

        return redirect()->route('admin.returns.index')->with([
            'message' => "Pengembalian sewa {$booking->booking_code} sukses diproses. Mobil telah tersedia kembali.",
            'alert-type' => 'success'
        ]);
    }
}
