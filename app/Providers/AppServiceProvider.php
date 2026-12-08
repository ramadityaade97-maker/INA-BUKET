<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->guardAgainstStaleViteHotFile();

        Paginator::defaultView('pagination.inabuket');

        $whatsappNumber = preg_replace('/\D+/', '', (string) config('inabuket.whatsapp'));
        $whatsappBase = 'https://wa.me/'.$whatsappNumber.'?text=';

        View::share([
            'brand' => config('inabuket.brand'),
            'categories' => config('inabuket.categories'),
            'defaultWhatsappUrl' => $whatsappBase.rawurlencode((string) config('inabuket.whatsapp_message')),
            'mapsUrl' => config('inabuket.brand.maps_url'),
        ]);
    }

    private function guardAgainstStaleViteHotFile(): void
    {
        $hotFile = public_path('hot');

        if (! is_file($hotFile) || ! is_file(public_path('build/manifest.json'))) {
            return;
        }

        $hotUrl = trim((string) @file_get_contents($hotFile));
        $parts = parse_url($hotUrl);
        $host = $parts['host'] ?? null;
        $port = $parts['port'] ?? null;

        if (! $host || ! $port) {
            return;
        }

        $socketHost = str_contains($host, ':') && ! str_starts_with($host, '[')
            ? "[{$host}]"
            : $host;

        $connection = @fsockopen($socketHost, (int) $port, $errno, $errstr, 0.2);

        if (is_resource($connection)) {
            fclose($connection);

            return;
        }

        @unlink($hotFile);
        Vite::useHotFile(storage_path('framework/vite.hot.disabled'));
    }
}
