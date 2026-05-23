<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $query = Driver::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('is_available', $request->status);
        }

        $drivers = $query->latest()->paginate(10);

        return view('admin.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'sim_number' => 'required|string|max:255',
            'daily_rate' => 'required|numeric|min:0',
        ]);

        $driver = Driver::create($request->all());

        ActivityLog::log('CREATE_DRIVER', "Menambahkan sopir baru: {$driver->name}");

        return redirect()->route('admin.drivers.index')->with([
            'message' => 'Sopir berhasil ditambahkan',
            'alert-type' => 'success'
        ]);
    }

    public function edit(Driver $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'sim_number' => 'required|string|max:255',
            'daily_rate' => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
        ]);

        $driver->update($request->all());

        ActivityLog::log('UPDATE_DRIVER', "Memperbarui data sopir: {$driver->name}");

        return redirect()->route('admin.drivers.index')->with([
            'message' => 'Sopir berhasil diperbarui',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Driver $driver)
    {
        ActivityLog::log('DELETE_DRIVER', "Menghapus sopir: {$driver->name}");

        $driver->delete();

        return redirect()->route('admin.drivers.index')->with([
            'message' => 'Sopir berhasil dihapus',
            'alert-type' => 'success'
        ]);
    }
}
