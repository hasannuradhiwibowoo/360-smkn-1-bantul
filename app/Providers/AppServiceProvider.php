<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Di luar produksi, akses relasi tanpa eager loading memicu exception
        // supaya N+1 ketahuan saat pengembangan, bukan diam-diam membebani
        // server. Di produksi dibiarkan mati agar satu rute tak terduga tidak
        // mematikan seluruh halaman.
        Model::preventLazyLoading(! app()->isProduction());
        Model::unguard(false);

        $this->registerPolicies();
        $this->shareViewData();
        $this->configureUrl();
        $this->configurePasswords();
    }

    /**
     * User memakai policy khusus; tidak ada lagi model konten di aplikasi.
     */
    private function registerPolicies(): void
    {
        Gate::policy(User::class, UserPolicy::class);
    }

    /**
     * Data yang dibutuhkan navbar, footer, dan layout — berasal dari config statis.
     */
    private function shareViewData(): void
    {
        View::composer(['layouts.app', 'components.navbar', 'components.footer', 'partials.flash'], function () {
            View::share([
                'school' => config('school'),
            ]);
        });
    }

    private function configureUrl(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }

    private function configurePasswords(): void
    {
        Password::defaults(fn () => $this->app->isProduction()
            ? Password::min(10)->letters()->mixedCase()->numbers()->symbols()
            : Password::min(8));
    }
}
