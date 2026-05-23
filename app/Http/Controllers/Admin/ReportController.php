<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function financial(Request $request)
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfMonth();

        // 1. Pemasukan (Total pembayaran yang tercatat dalam periode)
        $total_income = Payment::whereBetween('payment_date', [$startDate, $endDate])->sum('amount');

        // 2. Pengeluaran operasional (Pencatatan pengeluaran dalam periode)
        $total_expenses = Expense::whereBetween('date', [$startDate, $endDate])->sum('amount');

        // 3. Laba Rugi Bersih
        $net_profit = $total_income - $total_expenses;

        // 4. Detail Pengeluaran per Kategori untuk diagram / rincian
        $expense_categories = Expense::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('type, sum(amount) as total')
            ->groupBy('type')
            ->get();

        // 5. Kendaraan Paling Untung (Berdasarkan jumlah transaksi sewa bernilai paling besar yang selesai)
        $profitable_cars = Car::withCount(['bookings as total_rented' => function($q) {
                $q->where('status', 'selesai');
            }])
            ->get()
            ->map(function($car) {
                // Jumlah pemasukan mobil dari booking selesai
                $car->total_revenue = Booking::where('car_id', $car->id)
                    ->where('status', 'selesai')
                    ->sum('final_total');
                // Jumlah biaya servis mobil
                $car->total_service_cost = $car->services()->sum('cost');
                // Profit bersih mobil
                $car->net_car_profit = $car->total_revenue - $car->total_service_cost;
                return $car;
            })
            ->sortByDesc('net_car_profit')
            ->take(5);

        // 6. Kendaraan Paling Rugi (Berdasarkan biaya servis yang tinggi namun jarang disewa)
        $costly_cars = Car::withCount(['bookings as total_rented' => function($q) {
                $q->where('status', 'selesai');
            }])
            ->get()
            ->map(function($car) {
                $car->total_revenue = Booking::where('car_id', $car->id)
                    ->where('status', 'selesai')
                    ->sum('final_total');
                $car->total_service_cost = $car->services()->sum('cost');
                $car->net_car_profit = $car->total_revenue - $car->total_service_cost;
                return $car;
            })
            ->sortBy('net_car_profit')
            ->take(5);

        // Pemasukan Harian untuk Periode Tersebut (Untuk tabel list)
        $daily_revenues = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->selectRaw('payment_date, sum(amount) as total')
            ->groupBy('payment_date')
            ->orderBy('payment_date', 'desc')
            ->get();

        return view('admin.reports.financial', compact(
            'total_income',
            'total_expenses',
            'net_profit',
            'expense_categories',
            'profitable_cars',
            'costly_cars',
            'daily_revenues',
            'startDate',
            'endDate'
        ));
    }

    public function rental(Request $request)
    {
        // Statistik Rental
        $active_rentals = Booking::whereIn('status', ['booking', 'aktif'])->count();
        $completed_rentals = Booking::where('status', 'selesai')->count();

        // Kendaraan paling sering disewa
        $most_rented_cars = Car::withCount(['bookings as total_rented' => function($q) {
                $q->where('status', 'selesai');
            }])
            ->orderBy('total_rented', 'desc')
            ->take(5)
            ->get();

        // Pelanggan paling aktif
        $active_customers = Customer::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.reports.rental', compact(
            'active_rentals',
            'completed_rentals',
            'most_rented_cars',
            'active_customers'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfMonth();

        $total_income = Payment::whereBetween('payment_date', [$startDate, $endDate])->sum('amount');
        $total_expenses = Expense::whereBetween('date', [$startDate, $endDate])->sum('amount');
        $net_profit = $total_income - $total_expenses;

        $daily_revenues = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->selectRaw('payment_date, sum(amount) as total')
            ->groupBy('payment_date')
            ->orderBy('payment_date', 'desc')
            ->get();

        $expenses = Expense::whereBetween('date', [$startDate, $endDate])->orderBy('date', 'desc')->get();

        return view('admin.reports.export_pdf', compact(
            'total_income',
            'total_expenses',
            'net_profit',
            'daily_revenues',
            'expenses',
            'startDate',
            'endDate'
        ));
    }

    public function exportExcel(Request $request)
    {
        // Parser tabel HTML ramah Excel
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfMonth();

        $total_income = Payment::whereBetween('payment_date', [$startDate, $endDate])->sum('amount');
        $total_expenses = Expense::whereBetween('date', [$startDate, $endDate])->sum('amount');
        $net_profit = $total_income - $total_expenses;

        $daily_revenues = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->selectRaw('payment_date, sum(amount) as total')
            ->groupBy('payment_date')
            ->orderBy('payment_date', 'desc')
            ->get();

        $expenses = Expense::whereBetween('date', [$startDate, $endDate])->orderBy('date', 'desc')->get();

        // Output Excel format header
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Keuangan_{$startDate->format('Ymd')}_{$endDate->format('Ymd')}.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        return view('admin.reports.export_excel', compact(
            'total_income',
            'total_expenses',
            'net_profit',
            'daily_revenues',
            'expenses',
            'startDate',
            'endDate'
        ));
    }
}
