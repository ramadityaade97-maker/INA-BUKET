<footer class="footer">
    @php($onHome = request()->routeIs('home'))
    <div class="container">
        <div class="footer__top">
            <div class="footer__brand">
                @include('partials.logo', ['class' => 'brand--footer'])
                <p class="footer__description">
                    Rangkaian buket yang dibuat dengan perhatian, kreativitas, dan cinta untuk setiap momen berharga.
                </p>
                <a class="footer__instagram" href="{{ $brand['instagram_url'] }}" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.2" cy="6.8" r="1"/>
                    </svg>
                    {{ $brand['instagram'] }}
                </a>
            </div>

            <nav class="footer__column" aria-label="Navigasi footer">
                <h2 class="footer__title">Navigasi</h2>
                <ul class="footer__links">
                    <li><a href="{{ $onHome ? '#beranda' : route('home').'#beranda' }}">Beranda</a></li>
                    <li><a href="{{ $onHome ? '#tentang' : route('home').'#tentang' }}">Tentang Kami</a></li>
                    <li><a href="{{ $onHome ? '#produk' : route('home').'#produk' }}">Produk</a></li>
                    <li><a href="{{ $onHome ? '#galeri' : route('home').'#galeri' }}">Galeri</a></li>
                    <li><a href="{{ $onHome ? '#testimoni' : route('home').'#testimoni' }}">Testimoni</a></li>
                    <li><a href="{{ $onHome ? '#kontak' : route('home').'#kontak' }}">Kontak</a></li>
                    <li><a href="{{ route('order.create') }}">Form Pemesanan</a></li>
                </ul>
            </nav>

            <div class="footer__column">
                <h2 class="footer__title">Koleksi</h2>
                <ul class="footer__links">
                    @foreach ($categories as $slug => $label)
                        @continue($slug === 'all')
                        <li><a href="#produk">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer__column">
                <h2 class="footer__title">Kontak</h2>
                <ul class="footer__contact">
                    <li>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>{{ $brand['location'] }}</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.5L4 20l1.1-4.2A8.5 8.5 0 1 1 21 11.5Z"/></svg>
                        <a href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">WhatsApp Admin</a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1"/></svg>
                        <a href="{{ $brand['instagram_url'] }}" target="_blank" rel="noopener">{{ $brand['instagram'] }}</a>
                    </li>
                </ul>
                <a class="footer__cta" href="{{ route('order.create') }}">
                    Mulai pesanan
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>

        <div class="footer__bottom">
            <p>&copy; {{ date('Y') }} INA BUKET. All rights reserved.</p>
            <p class="footer__made">Dibuat dengan <span aria-hidden="true">♥</span> di Bali</p>
            <a class="footer__top-link" href="#beranda">
                Kembali ke atas
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
            </a>
        </div>
    </div>
</footer>
