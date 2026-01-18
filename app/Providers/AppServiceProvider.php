<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\QueryException;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Paginator::useBootstrap();

        // Aman untuk fresh install: jangan query sebelum tabel ada
        $setting = null;

        try {
            if (Schema::hasTable('settings')) {
                $setting = Setting::query()->first();
            }
        } catch (QueryException $e) {
            // DB belum ready / belum migrate / config salah → skip
            $setting = null;
        }

        View::share('setting', $setting);
    }
}
