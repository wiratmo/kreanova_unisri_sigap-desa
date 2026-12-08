<?php

namespace App\Providers;

use App\Models\Laporan;
use App\Models\PengumumanDesa;
use App\Models\Surat;
use App\Models\User;
use App\Models\Warga;
use App\Policies\LaporanPolicy;
use App\Policies\PengumumanDesaPolicy;
use App\Policies\SuratPolicy;
use App\Policies\UserPolicy;
use App\Policies\WargaPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        if (str_starts_with((string) config('app.url'), 'https://') || $this->app->environment('production')) {
            URL::forceScheme('https');
        }
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Warga::class, WargaPolicy::class);
        Gate::policy(Laporan::class, LaporanPolicy::class);
        Gate::policy(Surat::class, SuratPolicy::class);
        Gate::policy(PengumumanDesa::class, PengumumanDesaPolicy::class);

        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');
    }
}
