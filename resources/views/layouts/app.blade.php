<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', ($brand['name'] ?? 'INA BUKET').' | '.($brand['tagline'] ?? 'Beautiful Bouquets, Made with Love.'))</title>
    <meta name="description" content="@yield('meta_description', $brand['description'] ?? 'Ina Buket membuat buket custom untuk setiap momen berharga di Bali.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="theme-color" content="{{ $siteSettings['theme_rose'] ?? '#b76e79' }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brand['name'] ?? 'INA BUKET' }}">
    <meta property="og:title" content="@yield('title', ($brand['name'] ?? 'INA BUKET').' | '.($brand['tagline'] ?? 'Beautiful Bouquets, Made with Love.'))">
    <meta property="og:description" content="@yield('meta_description', $brand['description'] ?? '')">
    <meta property="og:image" content="{{ asset('images/hero-bouquet.jpg') }}">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if (! empty($themeOverridesCss))
        <style>{!! $themeOverridesCss !!}</style>
    @endif
</head>
<body>
    <a class="skip-link" href="#main">Langsung ke konten</a>

    @if (! empty($siteSettings['show_promo_banner']) && ! empty($siteSettings['promo_text']))
        <div class="promo-bar" role="region" aria-label="Pengumuman promo">
            <div class="container promo-bar__inner">
                @if (! empty($siteSettings['promo_badge']))
                    <span class="promo-bar__badge">{{ $siteSettings['promo_badge'] }}</span>
                @endif
                <span>{{ $siteSettings['promo_text'] }}</span>
                @if (! empty($siteSettings['promo_cta_label']) && ! empty($siteSettings['promo_cta_url']))
                    <a class="promo-bar__link" href="{{ $siteSettings['promo_cta_url'] }}">{{ $siteSettings['promo_cta_label'] }} &rarr;</a>
                @endif
            </div>
        </div>
    @endif

    @include('partials.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    @if ($siteSettings['show_floating_whatsapp'] ?? true)
        <a class="floating-whatsapp" href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener" aria-label="Hubungi {{ $brand['name'] ?? 'Ina Buket' }} via WhatsApp">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M19.05 4.91A9.82 9.82 0 0 0 12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.91-7.02ZM12.05 20.03h-.01a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.36c0-4.54 3.7-8.23 8.24-8.23 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.82c0 4.54-3.69 8.21-8.23 8.21Zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07s.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28Z"/>
            </svg>
            <span class="floating-whatsapp__pulse" aria-hidden="true"></span>
            <span class="floating-whatsapp__label">Chat admin</span>
        </a>
    @endif

    <button class="back-to-top" type="button" aria-label="Kembali ke atas" data-back-to-top>
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M12 19V5M5 12l7-7 7 7"/>
        </svg>
    </button>

    @stack('dialogs')
</body>
</html>
