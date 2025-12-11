<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Database\QueryException; // Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. PENGATURAN PAGINATION
        Paginator::useBootstrapFive(); 

        // 2. REGISTRASI CUSTOM VALIDATION RULE 'aktif'
        Validator::extend('aktif', function ($attribute, $value, $parameters, $validator) {
            // Logika: Memastikan nilai field (misalnya 'status_akun') sama dengan 'aktif'
            return $value === 'aktif';
        });

        // 3. BAGI DATA SETTING KE SEMUA VIEW (DIREVISI)
        try {
            // Menggunakan firstOrNew: Jika data ditemukan, ia diambil. Jika tidak, 
            // ia mengembalikan instance baru (tidak null).
            $setting = Setting::firstOrNew([]);
            
            // Set nilai default jika instance baru (karena tabel kosong)
            if (!$setting->exists) {
                $setting->app_name = 'SawitKu';
                $setting->logo = null; 
            }

            // Share variabel appSetting ke semua view
            View::share('appSetting', $setting);
            
        } catch (QueryException $e) {
            // Tangani error jika tabel 'settings' belum ada saat 'php artisan migrate' pertama kali dijalankan
            // Di Laravel modern, ini jarang terjadi, tapi tetap aman.
            $defaultSetting = new Setting(['app_name' => 'SawitKu', 'logo' => null]);
            View::share('appSetting', $defaultSetting);
        }
    }
}