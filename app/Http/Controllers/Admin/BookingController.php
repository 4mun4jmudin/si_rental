<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Payment;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['car', 'customer', 'driver']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($qCust) use ($search) {
                      $qCust->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('car', function($qCar) use ($search) {
                      $qCar->where('nama_mobil', 'like', "%{$search}%")
                           ->orWhere('plat_nomor', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $bookings = $query->latest()->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $customers = Customer::where('is_blacklisted', false)->get();
        
        // Mobil yang statusnya tersedia
        $cars = Car::where('status', 'tersedia')->get();
        
        // Sopir yang statusnya tersedia
        $drivers = Driver::where('is_available', true)->get();

        return view('admin.bookings.create', compact('customers', 'cars', 'drivers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|in:lepas kunci,dengan sopir',
            'driver_id' => 'required_if:type,dengan sopir|nullable|exists:drivers,id',
            'dp' => 'nullable|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'kilometer_awal' => 'required|integer|min:0',
            'catatan' => 'nullable|string',
        ]);

        $carId = $request->car_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // CHECK DOUBLE BOOKING: Cek apakah kendaraan sudah di-booking pada tanggal tersebut
        $overlap = Booking::where('car_id', $carId)
            ->where('status', '!=', 'dibatalkan')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })->exists();

        if ($overlap) {
            return redirect()->back()->withErrors([
                'car_id' => 'Kendaraan sudah di-booking atau sedang disewa oleh pelanggan lain pada tanggal yang dipilih.'
            ])->withInput();
        }

        // Cek jika driver juga sedang bertugas
        if ($request->type === 'dengan sopir' && $request->driver_id) {
            $driverOverlap = Booking::where('driver_id', $request->driver_id)
                ->where('status', '!=', 'dibatalkan')
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                          ->orWhereBetween('end_date', [$startDate, $endDate])
                          ->orWhere(function($q) use ($startDate, $endDate) {
                              $q->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                          });
                })->exists();

            if ($driverOverlap) {
                return redirect()->back()->withErrors([
                    'driver_id' => 'Sopir yang dipilih sudah memiliki jadwal penugasan pada tanggal tersebut.'
                ])->withInput();
            }
        }

        // Auto-generate invoice booking_code
        $todayStr = now()->format('Ymd');
        $lastBooking = Booking::whereDate('created_at', now()->toDateString())->count();
        $sequence = str_pad($lastBooking + 1, 4, '0', STR_PAD_LEFT);
        $bookingCode = "INV-{$todayStr}-{$sequence}";

        $booking = new Booking();
        $booking->booking_code = $bookingCode;
        $booking->customer_id = $request->customer_id;
        $booking->car_id = $request->car_id;
        $booking->driver_id = $request->driver_id;
        $booking->start_date = $request->start_date;
        $booking->end_date = $request->end_date;
        $booking->type = $request->type;
        $booking->dp = $request->dp ?? 0;
        $booking->diskon = $request->diskon ?? 0;
        $booking->kilometer_awal = $request->kilometer_awal;
        $booking->catatan = $request->catatan;
        $booking->status = 'booking';
        
        // Trigger model calculation methods
        $booking->calculateTotalPrice();
        
        // Tentukan payment_status awal
        if ($booking->dp > 0) {
            if ($booking->dp >= $booking->final_total) {
                $booking->payment_status = 'lunas';
            } else {
                $booking->payment_status = 'dp';
            }
        } else {
            $booking->payment_status = 'belum lunas';
        }

        $booking->save();

        // Update status mobil menjadi booking
        $car = Car::find($request->car_id);
        $car->update(['status' => 'booking']);

        // Jika ada DP, catat pembayaran pertama
        if ($request->dp > 0) {
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $request->dp,
                'payment_method' => 'cash',
                'payment_type' => 'dp',
                'payment_date' => now()->toDateString()
            ]);
        }

        ActivityLog::log('CREATE_RENTAL', "Membuat transaksi rental baru {$booking->booking_code} untuk {$booking->customer->name}");

        return redirect()->route('admin.bookings.index')->with([
            'message' => 'Pemesanan rental berhasil dibuat',
            'alert-type' => 'success'
        ]);
    }

    public function show(Booking $booking)
    {
        $booking->load(['car', 'customer', 'driver', 'payments']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function destroy(Booking $booking)
    {
        // Ubah status mobil kembali menjadi tersedia
        if ($booking->car) {
            $booking->car->update(['status' => 'tersedia']);
        }

        ActivityLog::log('DELETE_RENTAL', "Menghapus transaksi rental {$booking->booking_code}");

        $booking->delete();

        return redirect()->route('admin.bookings.index')->with([
            'message' => 'Transaksi sewa berhasil dihapus',
            'alert-type' => 'danger'
        ]);
    }

    public function invoice(Booking $booking)
    {
        $booking->load(['car', 'customer', 'driver', 'payments']);
        return view('admin.bookings.invoice', compact('booking'));
    }
}
