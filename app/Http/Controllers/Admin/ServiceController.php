<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Car;
use App\Models\Expense;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with('car');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('service_type', 'like', "%{$search}%")
                  ->orWhereHas('car', function($qCar) use ($search) {
                      $qCar->where('nama_mobil', 'like', "%{$search}%")
                           ->orWhere('plat_nomor', 'like', "%{$search}%");
                  });
            });
        }

        $services = $query->latest()->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $cars = Car::get(['id', 'nama_mobil', 'plat_nomor']);
        return view('admin.services.create', compact('cars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'service_type' => 'required|string|max:255',
            'service_date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'invoice_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'next_service_date' => 'nullable|date|after_or_equal:service_date',
        ]);

        $data = $request->except('invoice_image');

        if ($request->hasFile('invoice_image')) {
            $data['invoice_image'] = $request->file('invoice_image')->store('assets/services', 'public');
        }

        $service = Service::create($data);

        // Ubah status mobil menjadi servis
        $car = Car::find($request->car_id);
        $car->update(['status' => 'servis']);

        // OTOMATIS: Catat ke dalam pengeluaran operasional
        $expense = Expense::create([
            'type' => 'servis',
            'amount' => $service->cost,
            'date' => $service->service_date,
            'description' => "Biaya Servis {$service->service_type} - Mobil {$car->nama_mobil} ({$car->plat_nomor})",
            'reference_id' => $service->id,
        ]);

        ActivityLog::log('RECORD_SERVICE', "Mencatat servis {$service->service_type} untuk mobil {$car->nama_mobil} (Biaya: Rp " . number_format($service->cost, 2) . ")");

        return redirect()->route('admin.services.index')->with([
            'message' => 'Servis berhasil dicatat. Biaya otomatis masuk ke pengeluaran operasional.',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Service $service)
    {
        $car = $service->car;
        
        if ($service->invoice_image) {
            Storage::disk('public')->delete($service->invoice_image);
        }

        // Hapus pengeluaran operasional terkait
        Expense::where('type', 'servis')->where('reference_id', $service->id)->delete();

        ActivityLog::log('DELETE_SERVICE', "Menghapus riwayat servis {$service->service_type} mobil {$car->nama_mobil}");

        $service->delete();

        // Kembalikan status mobil menjadi tersedia jika tidak ada servis aktif lain
        if ($car) {
            $car->update(['status' => 'tersedia']);
        }

        return redirect()->route('admin.services.index')->with([
            'message' => 'Catatan servis berhasil dihapus',
            'alert-type' => 'danger'
        ]);
    }
}
