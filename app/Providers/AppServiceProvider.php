<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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

        $this->shareViewData();
        $this->configureUrl();
    }

    /**
     * Data yang dibutuhkan navbar, footer, dan layout — berasal dari config statis.
     */
    private function shareViewData(): void
    {
        View::composer(['layouts.app', 'components.navbar', 'components.footer'], function () {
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
}
