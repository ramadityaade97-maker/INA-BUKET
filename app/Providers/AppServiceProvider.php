<?php

namespace App\Providers;

use App\Services\SiteContentService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SiteContentService::class, fn () => new SiteContentService());
    }

    public function boot(SiteContentService $content): void
    {
        $this->guardAgainstStaleViteHotFile();

        Paginator::defaultView('pagination.inabuket');

        View::composer('*', function ($view) use ($content): void {
            $settings = $content->settings();
            $brand = $content->brand();

            $view->with([
                'siteSettings' => $settings,
                'brand' => $brand,
                'categories' => $content->categories(),
                'defaultWhatsappUrl' => $content->defaultWhatsappUrl(),
                'mapsUrl' => $brand['maps_url'],
                'themeOverridesCss' => $content->themeOverridesCss(),
            ]);
        });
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
