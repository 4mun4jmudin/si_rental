<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('assets/banners', 'public');
        }

        $banner = Banner::create($data);

        ActivityLog::log('CREATE_BANNER', "Menambahkan banner promo landing page baru");

        return redirect()->route('admin.banners.index')->with([
            'message' => 'Banner landing page berhasil ditambahkan',
            'alert-type' => 'success'
        ]);
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $request->file('image')->store('assets/banners', 'public');
        }

        $banner->update($data);

        ActivityLog::log('UPDATE_BANNER', "Memperbarui banner landing page");

        return redirect()->route('admin.banners.index')->with([
            'message' => 'Banner landing page berhasil diperbarui',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }

        ActivityLog::log('DELETE_BANNER', "Menghapus banner landing page");

        $banner->delete();

        return redirect()->route('admin.banners.index')->with([
            'message' => 'Banner landing page berhasil dihapus',
            'alert-type' => 'danger'
        ]);
    }
}
