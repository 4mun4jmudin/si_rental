<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->paginate(10);
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:promos,code',
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $promo = Promo::create($request->all());

        ActivityLog::log('CREATE_PROMO', "Membuat voucher promo baru: {$promo->code} (Diskon: {$promo->discount_value})");

        return redirect()->route('admin.promos.index')->with([
            'message' => 'Voucher promo berhasil dibuat',
            'alert-type' => 'success'
        ]);
    }

    public function edit(Promo $promo)
    {
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:promos,code,' . $promo->id,
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'required|boolean',
        ]);

        $promo->update($request->all());

        ActivityLog::log('UPDATE_PROMO', "Memperbarui voucher promo: {$promo->code}");

        return redirect()->route('admin.promos.index')->with([
            'message' => 'Voucher promo berhasil diperbarui',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Promo $promo)
    {
        ActivityLog::log('DELETE_PROMO', "Menghapus voucher promo: {$promo->code}");

        $promo->delete();

        return redirect()->route('admin.promos.index')->with([
            'message' => 'Voucher promo berhasil dihapus',
            'alert-type' => 'danger'
        ]);
    }
}
