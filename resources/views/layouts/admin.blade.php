<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Admin Pesanan | INA BUKET')</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,500;1,600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <a class="skip-link" href="#admin-main">Langsung ke konten</a>

    <header class="admin-header">
        <div class="container admin-header__inner">
            <a class="admin-brand" href="{{ route('admin.orders.index') }}">
                <span class="admin-brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 48 48" fill="none" focusable="false">
                        <g stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M24 21.5c-1.9-3.9-1.2-7.6.9-9.1 2.2 1.5 2.9 5.2.9 9.1Z"/>
                            <path d="M26.2 23c4.1-1.4 7.6-.2 8.7 2.1-1.8 2-5.6 2.2-9.1-.2Z"/>
                            <path d="M26.4 26c3.1 3 3.4 6.7 1.6 8.8-2.5-1-4.1-4.4-2.8-8.4Z"/>
                            <path d="M21.6 26c-3.1 3-3.4 6.7-1.6 8.8 2.5-1 4.1-4.4 2.8-8.4Z"/>
                            <path d="M21.8 23c-4.1-1.4-7.6-.2-8.7 2.1 1.8 2 5.6 2.2 9.1-.2Z"/>
                            <path d="M24 21.5v13"/>
                        </g>
                    </svg>
                </span>
                <span class="admin-brand__text">
                    <strong>INA BUKET</strong>
                    <small>Admin pesanan</small>
                </span>
            </a>

            <nav class="admin-nav" aria-label="Navigasi admin">
                <a href="{{ route('admin.orders.index') }}" @if (request()->routeIs('admin.orders.*')) aria-current="page" @endif>
                    Pesanan
                </a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener">
                    Lihat website
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </a>
            </nav>
        </div>
    </header>

    <main class="admin-main" id="admin-main">
        <div class="container">
            @if (session('admin_success'))
                <div class="admin-flash" role="status">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ session('admin_success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="admin-footer">
        <div class="container admin-footer__inner">
            <p>&copy; {{ date('Y') }} INA BUKET. Panel pesanan internal.</p>
            <a href="{{ route('home') }}">Kembali ke website</a>
        </div>
    </footer>
</body>
</html>
