<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        
        if(!is_null($setting)) {
            return view('admin.settings.edit', compact('setting'));
        }

        return view('admin.settings.create');
    }

    public function create()
    {
        return view('admin.settings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rental' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'footer_description' => 'required|string',
            'tentang_perusahaan' => 'required|string',
            'sejarah_perusahaan' => 'required|string',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('assets/logo', 'public');
        }

        Setting::create($data);

        ActivityLog::log('CREATE_SETTING', "Menginisialisasi pengaturan sistem website");

        return redirect()->route('admin.settings.index')->with([
            'message' => 'Pengaturan berhasil dibuat',
            'alert-type' => 'success'
        ]);
    }

    public function edit(Setting $setting)
    {
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request, Setting $setting)
    {   
        $request->validate([
            'nama_rental' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'footer_description' => 'required|string',
            'tentang_perusahaan' => 'required|string',
            'sejarah_perusahaan' => 'required|string',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('assets/logo', 'public');
        }

        $setting->update($data);

        ActivityLog::log('UPDATE_SETTING', "Memperbarui pengaturan sistem website");

        return redirect()->route('admin.settings.index')->with([
            'message' => 'Pengaturan berhasil diperbarui',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Setting $setting)
    {
        if ($setting->logo) {
            Storage::disk('public')->delete($setting->logo);
        }

        ActivityLog::log('DELETE_SETTING', "Menghapus pengaturan sistem website");

        $setting->delete();

        return redirect()->back()->with([
            'message' => 'Pengaturan berhasil dihapus',
            'alert-type' => 'danger'
        ]);
    }
}
