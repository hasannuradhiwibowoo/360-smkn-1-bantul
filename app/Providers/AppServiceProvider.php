<?php

namespace App\Providers;

use App\Models\Achievement;
use App\Models\BusinessUnit;
use App\Models\DistinguishedAlumni;
use App\Models\Download;
use App\Models\Facility;
use App\Models\News;
use App\Models\Organization;
use App\Models\PklPartner;
use App\Models\StudyProgram;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeachingFactory;
use App\Models\User;
use App\Observers\PublicContentCacheObserver;
use App\Policies\ResourcePolicy;
use App\Policies\UserPolicy;
use App\Support\SettingGroupCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Memo Setting::group() berlaku satu request; container dibangun ulang
        // tiap request sehingga cache tidak bocor ke request berikutnya.
        $this->app->singleton(SettingGroupCache::class);
    }

    public function boot(): void
    {
        // Di luar produksi, akses relasi tanpa eager loading memicu exception
        // supaya N+1 ketahuan saat pengembangan, bukan diam-diam membebani
        // server. Di produksi dibiarkan mati agar satu rute tak terduga tidak
        // mematikan seluruh halaman.
        Model::preventLazyLoading(! app()->isProduction());
        Model::unguard(false);

        $this->registerPolicies();
        $this->registerPublicContentObservers();
        $this->shareViewData();
        $this->configureUrl();
        $this->configurePasswords();
    }

    /**
     * Semua model konten memakai ResourcePolicy; User memakai policy khusus.
     */
    private function registerPolicies(): void
    {
        Gate::policy(User::class, UserPolicy::class);

        Gate::guessPolicyNamesUsing(function (string $modelClass) {
            if ($modelClass === User::class) {
                return null;
            }

            return ResourcePolicy::class;
        });
    }

    /**
     * Model konten yang tampil di halaman publik. Perubahan dari panel
     * admin harus memicu flush cache halaman publik supaya pengunjung
     * tidak melihat konten basi lebih lama dari TTL cache.
     */
    private function registerPublicContentObservers(): void
    {
        $models = [
            Achievement::class,
            BusinessUnit::class,
            Download::class,
            DistinguishedAlumni::class,
            Facility::class,
            News::class,
            Organization::class,
            PklPartner::class,
            StudyProgram::class,
            Subject::class,
            TeachingFactory::class,
            Teacher::class,
        ];

        foreach ($models as $model) {
            $model::observe(PublicContentCacheObserver::class);
        }
    }

    /**
     * Data yang dibutuhkan navbar, footer, dan layout — berasal dari config statis.
     */
    private function shareViewData(): void
    {
        View::composer(['layouts.app', 'components.navbar', 'components.footer', 'partials.flash'], function () {
            View::share([
                'school' => config('school'),
                'navPrograms' => collect(config('school.programs', [])),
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
