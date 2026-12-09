<?php

declare(strict_types=1);

/**
 * Ekspor halaman publik Laravel INA BUKET menjadi file HTML statis untuk GitHub Pages.
 *
 * Pemakaian:
 *   php scripts/export-static.php --base="/INA-BUKET" --origin="https://username.github.io" --out="dist"
 */

$options = getopt('', ['base::', 'origin::', 'out::']);

$rawBase = (string) ($options['base'] ?? getenv('STATIC_BASE_PATH') ?: '');
$base = $rawBase === '' || $rawBase === '/' ? '' : '/'.trim($rawBase, '/');

$rawOrigin = (string) ($options['origin'] ?? getenv('STATIC_SITE_ORIGIN') ?: '');
$origin = rtrim($rawOrigin, '/');

$outArg = (string) ($options['out'] ?? 'dist');
$rootDir = dirname(__DIR__);
$outDir = str_starts_with($outArg, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $outArg)
    ? $outArg
    : $rootDir.DIRECTORY_SEPARATOR.$outArg;

// Pastikan APP_KEY tersedia saat berjalan di CI (tanpa file .env)
if (! getenv('APP_KEY') && ! is_file($rootDir.'/.env')) {
    $fallbackKey = 'base64:'.base64_encode(random_bytes(32));
    putenv("APP_KEY={$fallbackKey}");
    $_ENV['APP_KEY'] = $fallbackKey;
    $_SERVER['APP_KEY'] = $fallbackKey;
}

require $rootDir.'/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require $rootDir.'/bootstrap/app.php';

/** @var \Illuminate\Contracts\Http\Kernel $kernel */
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$placeholderOrigin = 'http://inabuket.static';

$renderRoute = static function (string $uri) use ($kernel, $placeholderOrigin): string {
    $request = Illuminate\Http\Request::create($placeholderOrigin.$uri, 'GET');
    $response = $kernel->handle($request);

    if ($response->getStatusCode() !== 200) {
        fwrite(STDERR, "Gagal mengekspor {$uri}: HTTP {$response->getStatusCode()}\n");
        exit(1);
    }

    $content = (string) $response->getContent();
    $kernel->terminate($request, $response);

    return $content;
};

$rewriteUrls = static function (string $html) use ($placeholderOrigin, $base, $origin): string {
    $homeHref = $base !== '' ? "{$base}/" : '/';
    $ogPrefix = $origin !== '' ? "{$origin}{$base}" : $base;

    // Rewrite og:image agar tetap memiliki URL penuh bila origin diberikan
    $html = str_replace(
        'content="'.$placeholderOrigin.'/images/',
        'content="'.$ogPrefix.'/images/',
        $html
    );

    $replacements = [
        $placeholderOrigin.'/pesan?' => $base.'/pesan/?',
        '"'.$placeholderOrigin.'/pesan"' => '"'.$base.'/pesan/"',
        "'".$placeholderOrigin."/pesan'" => "'".$base."/pesan/'",
        $placeholderOrigin.'#' => $homeHref.'#',
        '"'.$placeholderOrigin.'"' => '"'.$homeHref.'"',
        "'".$placeholderOrigin."'" => "'".$homeHref."'",
        $placeholderOrigin.'/' => $homeHref,
    ];

    return strtr($html, $replacements);
};

$deleteDir = static function (string $dir) use (&$deleteDir): void {
    if (! is_dir($dir)) {
        return;
    }

    $items = scandir($dir);
    if ($items === false) {
        return;
    }

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $path = $dir.DIRECTORY_SEPARATOR.$item;
        if (is_dir($path)) {
            $deleteDir($path);
        } else {
            unlink($path);
        }
    }

    rmdir($dir);
};

$copyDir = static function (string $src, string $dst) use (&$copyDir): void {
    if (! is_dir($src)) {
        return;
    }

    if (! is_dir($dst) && ! mkdir($dst, 0755, true) && ! is_dir($dst)) {
        throw new RuntimeException("Gagal membuat direktori: {$dst}");
    }

    $items = scandir($src);
    if ($items === false) {
        return;
    }

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $srcPath = $src.DIRECTORY_SEPARATOR.$item;
        $dstPath = $dst.DIRECTORY_SEPARATOR.$item;

        if (is_dir($srcPath)) {
            $copyDir($srcPath, $dstPath);
        } else {
            copy($srcPath, $dstPath);
        }
    }
};

$deleteDir($outDir);
mkdir($outDir, 0755, true);
mkdir($outDir.DIRECTORY_SEPARATOR.'pesan', 0755, true);

$publicDir = $rootDir.DIRECTORY_SEPARATOR.'public';

if (! is_file($publicDir.'/build/manifest.json')) {
    fwrite(STDERR, "File public/build/manifest.json belum ada. Jalankan `npm run build` terlebih dahulu.\n");
    exit(1);
}

$copyDir($publicDir.DIRECTORY_SEPARATOR.'build', $outDir.DIRECTORY_SEPARATOR.'build');
$copyDir($publicDir.DIRECTORY_SEPARATOR.'images', $outDir.DIRECTORY_SEPARATOR.'images');
$copyDir($publicDir.DIRECTORY_SEPARATOR.'uploads', $outDir.DIRECTORY_SEPARATOR.'uploads');

foreach (['favicon.svg', 'favicon.ico', 'robots.txt'] as $staticFile) {
    $srcFile = $publicDir.DIRECTORY_SEPARATOR.$staticFile;
    if (is_file($srcFile)) {
        copy($srcFile, $outDir.DIRECTORY_SEPARATOR.$staticFile);
    }
}

file_put_contents($outDir.DIRECTORY_SEPARATOR.'.nojekyll', '');

// Bootstrap kernel sekali lalu paksa driver array & mode ekspor statis (tanpa butuh SQLite)
$kernel->bootstrap();
$app['config']->set('inabuket.static_export', true);
$app['config']->set('session.driver', 'array');
$app['config']->set('cache.default', 'array');

$homeHtml = $rewriteUrls($renderRoute('/'));
$orderHtml = $rewriteUrls($renderRoute('/pesan'));

file_put_contents($outDir.DIRECTORY_SEPARATOR.'index.html', $homeHtml);
file_put_contents($outDir.DIRECTORY_SEPARATOR.'404.html', $homeHtml);
file_put_contents($outDir.DIRECTORY_SEPARATOR.'pesan'.DIRECTORY_SEPARATOR.'index.html', $orderHtml);

echo "Ekspor statis selesai di: {$outDir} (base: '".($base === '' ? '/' : $base)."')\n";
