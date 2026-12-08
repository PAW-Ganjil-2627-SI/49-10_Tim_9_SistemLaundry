<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        Password::defaults(fn () => Password::min(8)->rules(['regex:/\A[^\x00]{1,72}\z/']));

        if (parse_url(config('app.url'), PHP_URL_SCHEME) === 'https') {
            URL::useOrigin(config('app.url'));
            URL::forceScheme('https');
        }
    }
}
