<?php

namespace App\Http\Controllers\Admin;

use App\Models\Car;
use App\Models\Type;
use App\Models\CarGallery;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::with('type');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_mobil', 'like', "%{$search}%")
                  ->orWhere('plat_nomor', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type_id')) {
            $query->where('type_id', $request->type_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cars = $query->latest()->paginate(10);
        $types = Type::get(['id', 'nama']);

        return view('admin.cars.index', compact('cars', 'types'));
    }

    public function create()
    {
        $types = Type::get(['id', 'nama']);
        return view('admin.cars.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'plat_nomor' => 'required|string|max:255|unique:cars,plat_nomor',
            'merk' => 'required|string|max:255',
            'type_id' => 'required|numeric',
            'price' => 'required|numeric|min:0',
            'denda_telat' => 'required|numeric|min:0',
            'penumpang' => 'required|numeric|min:1',
            'pintu' => 'required|numeric|min:1',
            'bbm' => 'required|string',
            'transmisi' => 'required|in:manual,automatic',
            'tahun' => 'required|numeric',
            'warna' => 'required|string',
            'no_rangka' => 'nullable|string',
            'no_mesin' => 'nullable|string',
            'tanggal_pajak' => 'nullable|date',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $data = $request->except(['image', 'images']);
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('assets/cars', 'public');
        }

        $data['slug'] = Str::slug($request->nama_mobil, '-');
        $data['status'] = 'tersedia';

        $car = Car::create($data);

        // Upload multiple images to gallery
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('assets/gallery', 'public');
                CarGallery::create([
                    'car_id' => $car->id,
                    'image' => $path,
                    'is_cover' => false
                ]);
            }
        }

        ActivityLog::log('CREATE_CAR', "Menambahkan armada baru: {$car->nama_mobil} (Plat: {$car->plat_nomor})");

        return redirect()->route('admin.cars.index')->with([
            'message' => 'Kendaraan berhasil ditambahkan',
            'alert-type' => 'success'
        ]);
    }

    public function show(Car $car)
    {
        $bookings = $car->bookings()->with('customer')->latest()->paginate(10);
        $services = $car->services()->latest()->take(5)->get();
        return view('admin.cars.show', compact('car', 'bookings', 'services'));
    }

    public function edit(Car $car)
    {
        $types = Type::get(['id', 'nama']);
        return view('admin.cars.edit', compact('car', 'types'));
    }

    public function update(Request $request, Car $car)
    {
        $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'plat_nomor' => 'required|string|max:255|unique:cars,plat_nomor,' . $car->id,
            'merk' => 'required|string|max:255',
            'type_id' => 'required|numeric',
            'price' => 'required|numeric|min:0',
            'denda_telat' => 'required|numeric|min:0',
            'penumpang' => 'required|numeric|min:1',
            'pintu' => 'required|numeric|min:1',
            'bbm' => 'required|string',
            'transmisi' => 'required|in:manual,automatic',
            'tahun' => 'required|numeric',
            'warna' => 'required|string',
            'no_rangka' => 'nullable|string',
            'no_mesin' => 'nullable|string',
            'tanggal_pajak' => 'nullable|date',
            'description' => 'required|string',
            'status' => 'required|in:tersedia,disewa,booking,servis',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $data = $request->except(['image', 'images']);

        if ($request->hasFile('image')) {
            if ($car->image) {
                Storage::disk('public')->delete($car->image);
            }
            $data['image'] = $request->file('image')->store('assets/cars', 'public');
        }

        $data['slug'] = Str::slug($request->nama_mobil, '-');

        $car->update($data);

        // Upload multiple images to gallery
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('assets/gallery', 'public');
                CarGallery::create([
                    'car_id' => $car->id,
                    'image' => $path,
                    'is_cover' => false
                ]);
            }
        }

        ActivityLog::log('UPDATE_CAR', "Memperbarui data armada: {$car->nama_mobil}");

        return redirect()->route('admin.cars.index')->with([
            'message' => 'Kendaraan berhasil diperbarui',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Car $car)
    {
        if ($car->image) {
            Storage::disk('public')->delete($car->image);
        }

        foreach ($car->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->image);
        }

        ActivityLog::log('DELETE_CAR', "Menghapus armada: {$car->nama_mobil}");

        $car->delete();

        return redirect()->route('admin.cars.index')->with([
            'message' => 'Kendaraan berhasil dihapus',
            'alert-type' => 'success'
        ]);
    }
}
