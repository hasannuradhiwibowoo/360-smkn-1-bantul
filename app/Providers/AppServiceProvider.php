<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->shareViewData();
        $this->configureUrl();
    }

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
