<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Paksa HTTPS dan hilangkan index.php dari generator URL
        if (config('app.env') !== 'local' || request()->server('HTTP_X_FORWARDED_PROTO') == 'https') {
            URL::forceScheme('https');
        }

        // Jika request terdeteksi mengandung index.php, paksa reset Root URL
        URL::forceRootUrl(config('app.url'));
    }
}
