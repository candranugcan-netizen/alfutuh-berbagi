<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Jika ada variabel PUBLIC_PATH di file .env, gunakan jalur tersebut
        if (env('PUBLIC_PATH')) {
            $this->app->usePublicPath(base_path(env('PUBLIC_PATH')));
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useTailwind();
        Paginator::defaultView('vendor.pagination.tailwind');
        Carbon::setLocale('id');
        date_default_timezone_set(config('app.timezone', 'Asia/Jakarta'));
    }
}
