<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        if ($request->filled('blacklist')) {
            $query->where('is_blacklisted', $request->blacklist);
        }

        $customers = $query->latest()->paginate(10);

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|string|max:255|unique:customers,nik',
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'ktp_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sim_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['ktp_image', 'sim_image']);

        if ($request->hasFile('ktp_image')) {
            $data['ktp_image'] = $request->file('ktp_image')->store('assets/ktp', 'public');
        }

        if ($request->hasFile('sim_image')) {
            $data['sim_image'] = $request->file('sim_image')->store('assets/sim', 'public');
        }

        $customer = Customer::create($data);

        ActivityLog::log('CREATE_CUSTOMER', "Menambahkan pelanggan baru: {$customer->name} (NIK: {$customer->nik})");

        return redirect()->route('admin.customers.index')->with([
            'message' => 'Pelanggan berhasil ditambahkan',
            'alert-type' => 'success'
        ]);
    }

    public function show(Customer $customer)
    {
        $bookings = $customer->bookings()->with('car')->latest()->paginate(10);
        return view('admin.customers.show', compact('customer', 'bookings'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|string|max:255|unique:customers,nik,' . $customer->id,
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'ktp_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sim_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'rating' => 'required|in:baik,normal,risiko tinggi',
        ]);

        $data = $request->except(['ktp_image', 'sim_image']);

        if ($request->hasFile('ktp_image')) {
            if ($customer->ktp_image) {
                Storage::disk('public')->delete($customer->ktp_image);
            }
            $data['ktp_image'] = $request->file('ktp_image')->store('assets/ktp', 'public');
        }

        if ($request->hasFile('sim_image')) {
            if ($customer->sim_image) {
                Storage::disk('public')->delete($customer->sim_image);
            }
            $data['sim_image'] = $request->file('sim_image')->store('assets/sim', 'public');
        }

        $customer->update($data);

        ActivityLog::log('UPDATE_CUSTOMER', "Memperbarui pelanggan: {$customer->name}");

        return redirect()->route('admin.customers.index')->with([
            'message' => 'Pelanggan berhasil diperbarui',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Customer $customer)
    {
        if ($customer->ktp_image) {
            Storage::disk('public')->delete($customer->ktp_image);
        }
        if ($customer->sim_image) {
            Storage::disk('public')->delete($customer->sim_image);
        }

        ActivityLog::log('DELETE_CUSTOMER', "Menghapus pelanggan: {$customer->name}");

        $customer->delete();

        return redirect()->route('admin.customers.index')->with([
            'message' => 'Pelanggan berhasil dihapus',
            'alert-type' => 'success'
        ]);
    }

    public function toggleBlacklist(Customer $customer)
    {
        $customer->is_blacklisted = !$customer->is_blacklisted;
        $customer->save();

        $status = $customer->is_blacklisted ? 'dimasukkan ke daftar hitam (blacklist)' : 'dikeluarkan dari daftar hitam';
        ActivityLog::log('TOGGLE_BLACKLIST', "Pelanggan {$customer->name} {$status}");

        return redirect()->back()->with([
            'message' => "Pelanggan {$customer->name} berhasil {$status}",
            'alert-type' => 'success'
        ]);
    }
}
