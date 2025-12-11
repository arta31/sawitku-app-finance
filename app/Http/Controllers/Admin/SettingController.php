<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan dan memastikan data setting ada (firstOrCreate).
     */
    public function index()
    {
        // Menggunakan firstOrCreate: Jika data ada, diambil. Jika tidak ada, 
        // dibuat satu baris baru dengan nilai default, dan instance dikembalikan.
        $setting = Setting::firstOrCreate(
            [], // Kriteria pencarian (kosong karena hanya ada 1 baris setting)
            [
                'app_name' => 'SawitKu', // Nilai default jika baris baru dibuat
                'logo' => null
            ]
        );
        
        return view('pages.admin.settings.index', compact('setting'));
    }

    /**
     * Memproses pembaruan pengaturan.
     */
    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:50',
            'logo'     => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        // Mengambil instance setting yang ada. Jika belum ada, 
        // firstOrCreate akan membuat dan mengembalikannya.
        $setting = Setting::firstOrCreate([]);
        
        $data = ['app_name' => $request->app_name];

        // Logika Upload Logo
        if ($request->hasFile('logo')) {
            
            // 1. Hapus logo lama jika ada (AMAN karena $setting kini pasti objek)
            // Menggunakan Storage::disk('public')->exists() yang lebih spesifik.
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }
            
            // 2. Simpan logo baru
            // Pastikan path penyimpanan konsisten dengan model
            $path = $request->file('logo')->store('settings', 'public');
            $data['logo'] = $path;
        }

        // Simpan perubahan data, baik itu baris yang baru dibuat atau yang sudah ada
        $setting->update($data);

        return back()->with('success', 'Pengaturan aplikasi berhasil diupdate!');
    }
}