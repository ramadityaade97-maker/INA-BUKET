<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Back Office | INA BUKET')</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,500;1,600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body bo-body">
    <a class="skip-link" href="#admin-main">Langsung ke konten</a>

    <div class="bo-shell">
        <aside class="bo-sidebar" id="bo-sidebar" data-bo-sidebar>
            <div class="bo-sidebar__head">
                <a class="bo-brand" href="{{ route('admin.dashboard') }}">
                    <span class="bo-brand__mark" aria-hidden="true">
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
                    <span class="bo-brand__text">
                        <strong>{{ $brand['name'] ?? 'INA BUKET' }}</strong>
                        <small>Back Office CMS</small>
                    </span>
                </a>
                <button class="bo-sidebar__close" type="button" aria-label="Tutup menu" data-bo-close>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>

            <nav class="bo-nav" aria-label="Menu Back Office">
                <p class="bo-nav__group">Utama</p>
                <a class="bo-nav__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/></svg>
                    Dashboard
                </a>
                <a class="bo-nav__link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 8h12l-1 12H7L6 8Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8V6a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    Pesanan Masuk
                </a>

                <p class="bo-nav__group">Konten Website</p>
                <a class="bo-nav__link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 20c-5-3.2-7.5-6.2-7.5-9.4A4.1 4.1 0 0 1 12 7.6a4.1 4.1 0 0 1 7.5 3c0 3.2-2.5 6.2-7.5 9.4Z" stroke="currentColor" stroke-width="1.6"/></svg>
                    Produk Buket
                </a>
                <a class="bo-nav__link {{ request()->routeIs('admin.gallery.*') ? 'is-active' : '' }}" href="{{ route('admin.gallery.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><circle cx="8.5" cy="9.5" r="1.5" stroke="currentColor" stroke-width="1.5"/><path d="m21 16-5-5-6 6-2.5-2.5L3 19" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                    Galeri Foto
                </a>
                <a class="bo-nav__link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}" href="{{ route('admin.testimonials.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.5L4 20l1.1-4.2A8.5 8.5 0 1 1 21 11.5Z" stroke="currentColor" stroke-width="1.6"/></svg>
                    Testimoni
                </a>

                <p class="bo-nav__group">Kustomisasi &amp; Fitur</p>
                <a class="bo-nav__link {{ request()->routeIs('admin.features.*') ? 'is-active' : '' }}" href="{{ route('admin.features.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="7" width="18" height="10" rx="5" stroke="currentColor" stroke-width="1.6"/><circle cx="15" cy="12" r="2.8" fill="currentColor"/></svg>
                    Fitur, Promo &amp; FAQ
                </a>
                <a class="bo-nav__link {{ request()->routeIs('admin.sections.*') ? 'is-active' : '' }}" href="{{ route('admin.sections.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="6" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="3" y="14" width="18" height="6" rx="1.5" stroke="currentColor" stroke-width="1.6"/></svg>
                    Custom Section
                </a>
                <a class="bo-nav__link {{ request()->routeIs('admin.order-form.*') ? 'is-active' : '' }}" href="{{ route('admin.order-form.edit') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 4h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6"/><path d="M9 9h6M9 13h6M9 17h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    Form Pesan
                </a>
                <a class="bo-nav__link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}" href="{{ route('admin.settings.edit') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 0 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.8-.3 1.6 1.6 0 0 0-1 1.5V21a2 2 0 0 1-4 0v-.1a1.6 1.6 0 0 0-1-1.5 1.6 1.6 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.6 1.6 0 0 0 .3-1.8 1.6 1.6 0 0 0-1.5-1H3a2 2 0 0 1 0-4h.1a1.6 1.6 0 0 0 1.5-1 1.6 1.6 0 0 0-.3-1.8l-.1-.1a2 2 0 0 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 1.8.3H9a1.6 1.6 0 0 0 1-1.5V3a2 2 0 0 1 4 0v.1a1.6 1.6 0 0 0 1 1.5 1.6 1.6 0 0 0 1.8-.3l.1-.1a2 2 0 0 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0-.3 1.8V9c0 .7.4 1.3 1 1.5h.1a2 2 0 0 1 0 4h-.1c-.6.2-1 .8-1 1.5Z" stroke="currentColor" stroke-width="1.5"/></svg>
                    Website &amp; Tema
                </a>
            </nav>

            <div class="bo-sidebar__foot">
                <a class="bo-sidebar__site" href="{{ route('home') }}" target="_blank" rel="noopener">
                    Lihat Website Publik
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="bo-sidebar__logout" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Keluar ({{ session('inabuket_admin_user', 'admin') }})
                    </button>
                </form>
            </div>
        </aside>

        <div class="bo-backdrop" data-bo-backdrop hidden></div>

        <div class="bo-workspace">
            <header class="bo-topbar">
                <button class="bo-topbar__menu" type="button" aria-label="Buka menu navigasi" data-bo-open>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
                <div class="bo-topbar__title">
                    <span>Back Office</span>
                    <strong>@yield('page_title', 'Panel Pengelola')</strong>
                </div>
                <div class="bo-topbar__actions">
                    <a class="btn btn--outline btn--sm" href="{{ route('home') }}" target="_blank" rel="noopener">
                        Lihat Website
                    </a>
                </div>
            </header>

            <main class="admin-main bo-main" id="admin-main">
                <div class="bo-container">
                    @if (session('admin_success'))
                        <div class="admin-flash" role="status">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ session('admin_success') }}
                        </div>
                    @endif

                    @if (session('admin_error'))
                        <div class="admin-flash admin-flash--error" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v5M12 16h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            {{ session('admin_error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="admin-flash admin-flash--error" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v5M12 16h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            <div>
                                <strong>Periksa kembali isian formulir:</strong>
                                <ul class="bo-error-list">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="admin-footer">
                <div class="bo-container admin-footer__inner">
                    <p>&copy; {{ date('Y') }} {{ $brand['name'] ?? 'INA BUKET' }}. Back Office CMS.</p>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener">Buka website utama</a>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
