<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Jam WIB. Jika APP_TIMEZONE di .env belum diisi (bawaan UTC), pakai Asia/Jakarta
        if (config('app.timezone') === 'UTC') {
            config(['app.timezone' => 'Asia/Jakarta']);
            date_default_timezone_set('Asia/Jakarta');
        }
    }

    public function boot(): void
    {
        app()->setLocale('id');
        \Carbon\Carbon::setLocale('id');
        Paginator::useBootstrapFive();

        // $setting('school_phone', 'default') bisa dipakai di semua view Blade
        View::share('setting', fn (string $key, $default = null) => Setting::get($key, $default));
    }
}
