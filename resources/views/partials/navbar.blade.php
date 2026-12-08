<header class="site-header" data-header>
    @php($onHome = request()->routeIs('home'))
    <div class="container site-header__inner">
        @include('partials.logo', ['class' => 'brand--header'])

        <nav class="nav" aria-label="Navigasi utama">
            <ul class="nav__list">
                <li><a class="nav__link" href="{{ $onHome ? '#beranda' : route('home').'#beranda' }}" data-nav-link>Beranda</a></li>
                <li><a class="nav__link" href="{{ $onHome ? '#tentang' : route('home').'#tentang' }}" data-nav-link>Tentang Kami</a></li>
                <li><a class="nav__link" href="{{ $onHome ? '#produk' : route('home').'#produk' }}" data-nav-link>Produk</a></li>
                <li><a class="nav__link" href="{{ $onHome ? '#galeri' : route('home').'#galeri' }}" data-nav-link>Galeri</a></li>
                <li><a class="nav__link" href="{{ $onHome ? '#testimoni' : route('home').'#testimoni' }}" data-nav-link>Testimoni</a></li>
                <li><a class="nav__link" href="{{ $onHome ? '#kontak' : route('home').'#kontak' }}" data-nav-link>Kontak</a></li>
            </ul>
        </nav>

        <div class="site-header__actions">
            <a class="btn btn--primary btn--nav site-header__cta" href="{{ route('order.create') }}">
                Pesan Sekarang
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>

            <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-nav" data-nav-toggle>
                <span class="nav-toggle__lines" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>
    </div>

    <div class="mobile-nav" id="mobile-nav" data-mobile-nav aria-hidden="true" inert>
        <nav aria-label="Navigasi mobile">
            <ul class="mobile-nav__list">
                <li><a class="mobile-nav__link" href="{{ $onHome ? '#beranda' : route('home').'#beranda' }}" data-mobile-link><span>01</span>Beranda</a></li>
                <li><a class="mobile-nav__link" href="{{ $onHome ? '#tentang' : route('home').'#tentang' }}" data-mobile-link><span>02</span>Tentang Kami</a></li>
                <li><a class="mobile-nav__link" href="{{ $onHome ? '#produk' : route('home').'#produk' }}" data-mobile-link><span>03</span>Produk</a></li>
                <li><a class="mobile-nav__link" href="{{ $onHome ? '#galeri' : route('home').'#galeri' }}" data-mobile-link><span>04</span>Galeri</a></li>
                <li><a class="mobile-nav__link" href="{{ $onHome ? '#testimoni' : route('home').'#testimoni' }}" data-mobile-link><span>05</span>Testimoni</a></li>
                <li><a class="mobile-nav__link" href="{{ $onHome ? '#kontak' : route('home').'#kontak' }}" data-mobile-link><span>06</span>Kontak</a></li>
            </ul>
        </nav>
        <a class="btn btn--primary btn--block" href="{{ route('order.create') }}">
            Pesan Sekarang
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <p class="mobile-nav__meta">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            {{ $brand['location'] }}
        </p>
    </div>
</header>
