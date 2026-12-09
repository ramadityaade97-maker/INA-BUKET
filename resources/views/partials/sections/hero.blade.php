<section class="hero" id="beranda">
    <div class="hero__backdrop" aria-hidden="true">
        <span class="hero__orb hero__orb--one"></span>
        <span class="hero__orb hero__orb--two"></span>
        <span class="hero__orb hero__orb--three"></span>
        <svg class="hero__sprig hero__sprig--left" viewBox="0 0 180 320" fill="none" focusable="false">
            <path d="M92 320c-7-70-4-137 18-202" stroke="currentColor" stroke-width="1.1"/>
            <path d="M108 148c-35-14-51-38-50-68 31 5 51 27 50 68Z" stroke="currentColor" stroke-width="1.1"/>
            <path d="M102 178c34-17 54-42 56-73-33 8-53 32-56 73Z" stroke="currentColor" stroke-width="1.1"/>
            <path d="M96 210c-30-6-48-24-54-48 26 1 45 17 54 48Z" stroke="currentColor" stroke-width="1.1"/>
        </svg>
        <svg class="hero__sprig hero__sprig--right" viewBox="0 0 140 260" fill="none" focusable="false">
            <path d="M72 260c2-56 14-109 40-160" stroke="currentColor" stroke-width="1.1"/>
            <path d="M94 134c-27-13-39-34-37-60 25 6 39 26 37 60Z" stroke="currentColor" stroke-width="1.1"/>
            <path d="M87 160c27-14 43-35 44-60-26 7-42 27-44 60Z" stroke="currentColor" stroke-width="1.1"/>
        </svg>
    </div>

    <div class="container hero__inner">
        <div class="hero__content">
            @if (! empty($siteSettings['hero_eyebrow']))
                <p class="eyebrow" data-reveal>{{ $siteSettings['hero_eyebrow'] }}</p>
            @endif

            <h1 class="hero__title" data-reveal data-reveal-delay="1">
                {{ $siteSettings['hero_title'] ?? 'Beautiful' }}
                @if (! empty($siteSettings['hero_title_accent']))
                    <em>{{ $siteSettings['hero_title_accent'] }}</em>,
                @endif
                @if (! empty($siteSettings['hero_title_line2']))
                    <br>{{ $siteSettings['hero_title_line2'] }}
                @endif
            </h1>

            <p class="hero__description" data-reveal data-reveal-delay="2">
                {{ $siteSettings['hero_description'] ?? 'Temukan buket spesial untuk setiap momen berharga bersama Ina Buket.' }}
            </p>

            <div class="hero__actions" data-reveal data-reveal-delay="3">
                <a class="btn btn--primary" href="#produk" data-scroll>
                    Lihat Koleksi
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <a class="btn btn--outline" href="{{ route('order.create') }}">
                    Pesan Sekarang
                </a>
            </div>

            <ul class="hero__trust" data-reveal data-reveal-delay="4">
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6"/></svg>
                    Handcrafted
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6"/></svg>
                    Custom design
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6"/></svg>
                    Made in Bali
                </li>
            </ul>
        </div>

        <div class="hero__media" data-reveal data-reveal-delay="2">
            <div class="hero__arch">
                <div class="hero__image-wrap">
                    <img
                        src="{{ $heroImageUrl ?? asset('images/hero-bouquet.jpg') }}"
                        alt="Buket bunga khas {{ $brand['name'] ?? 'Ina Buket' }}"
                        fetchpriority="high"
                        decoding="async"
                    >
                </div>
            </div>

            <div class="hero__stamp" aria-hidden="true">
                <svg class="hero__stamp-flower" viewBox="0 0 48 48" fill="none" focusable="false">
                    <path d="M24 23c-3.2-6.4-2-11.6 1.5-13.6 3.4 2.2 4.1 7.6 1.2 13.6Z" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M27 25c6.2-2.4 11.4-.6 12.8 2.8-2.7 3-8.3 3.1-13.5-.5Z" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M29 29c2.9 4.8 2.4 9.4-.2 11.2-2.8-1.5-4-6-2.6-10.4Z" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M19 29c-2.9 4.8-2.4 9.4.2 11.2 2.8-1.5 4-6 2.6-10.4Z" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M21 25c-6.2-2.4-11.4-.6-12.8 2.8 2.7 3 8.3 3.1 13.5-.5Z" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M24 23v17" stroke="currentColor" stroke-width="1.2"/>
                </svg>
                <span>Handmade</span>
                <span>with love</span>
                <span>in Bali</span>
            </div>

            <div class="hero__note">
                <span class="hero__note-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" focusable="false">
                        <path d="M12 20c-5-3.2-7.5-6.2-7.5-9.4A4.1 4.1 0 0 1 12 7.6a4.1 4.1 0 0 1 7.5 3c0 3.2-2.5 6.2-7.5 9.4Z" stroke="currentColor" stroke-width="1.3"/>
                    </svg>
                </span>
                <p>{{ $siteSettings['hero_note'] ?? 'Setiap buket dirangkai dengan perhatian pada detail.' }}</p>
            </div>

            <span class="hero__sparkle hero__sparkle--one" aria-hidden="true"></span>
            <span class="hero__sparkle hero__sparkle--two" aria-hidden="true"></span>
        </div>
    </div>
</section>
