<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['booking.customer', 'booking.car']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('booking', function($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($qCust) use ($search) {
                      $qCust->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $payments = $query->latest()->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $bookings = Booking::whereIn('payment_status', ['belum lunas', 'dp'])
            ->where('status', '!=', 'dibatalkan')
            ->get();
            
        $selected_booking = null;
        if ($request->filled('booking_id')) {
            $selected_booking = Booking::with(['car', 'customer'])->find($request->booking_id);
        }

        return view('admin.payments.create', compact('bookings', 'selected_booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,transfer,qris',
            'payment_type' => 'required|in:dp,cicilan,pelunasan',
            'proof_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'payment_date' => 'required|date',
        ]);

        $booking = Booking::find($request->booking_id);
        
        $data = $request->except('proof_image');
        
        if ($request->hasFile('proof_image')) {
            $data['proof_image'] = $request->file('proof_image')->store('assets/payments', 'public');
        }

        $payment = Payment::create($data);

        // Update payment status di tabel booking
        $totalPaid = $booking->payments()->sum('amount');
        if ($totalPaid >= $booking->final_total) {
            $booking->update(['payment_status' => 'lunas']);
        } elseif ($totalPaid > 0) {
            $booking->update(['payment_status' => 'dp']);
        } else {
            $booking->update(['payment_status' => 'belum lunas']);
        }

        ActivityLog::log('RECORD_PAYMENT', "Mencatat pembayaran sebesar Rp " . number_format($payment->amount, 2) . " untuk sewa {$booking->booking_code} ({$booking->customer->name})");

        return redirect()->route('admin.payments.index')->with([
            'message' => 'Pembayaran berhasil dicatat',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Payment $payment)
    {
        $booking = $payment->booking;
        $paymentAmount = $payment->amount;

        ActivityLog::log('DELETE_PAYMENT', "Menghapus pembayaran Rp " . number_format($paymentAmount, 2) . " dari sewa {$booking->booking_code}");

        $payment->delete();

        // Recalculate payment status
        if ($booking) {
            $totalPaid = $booking->payments()->sum('amount');
            if ($totalPaid >= $booking->final_total) {
                $booking->update(['payment_status' => 'lunas']);
            } elseif ($totalPaid > 0) {
                $booking->update(['payment_status' => 'dp']);
            } else {
                $booking->update(['payment_status' => 'belum lunas']);
            }
        }

        return redirect()->route('admin.payments.index')->with([
            'message' => 'Pembayaran berhasil dihapus',
            'alert-type' => 'danger'
        ]);
    }
}
