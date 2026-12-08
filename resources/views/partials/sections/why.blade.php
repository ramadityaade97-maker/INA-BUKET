<section class="section why" id="keunggulan">
    <svg class="why__bloom" viewBox="0 0 520 520" fill="none" aria-hidden="true" focusable="false">
        <circle cx="260" cy="260" r="236" stroke="currentColor" stroke-width="1"/>
        <circle cx="260" cy="260" r="170" stroke="currentColor" stroke-width="1"/>
        <path d="M260 196c-36-73-18-130 21-150 38 25 45 88 12 151Z" stroke="currentColor" stroke-width="1"/>
        <path d="M294 218c72-28 128-6 142 35-31 34-94 34-152-8Z" stroke="currentColor" stroke-width="1"/>
        <path d="M319 264c50 54 53 112 22 143-42-18-63-76-48-136Z" stroke="currentColor" stroke-width="1"/>
        <path d="M253 288c-15 74-62 112-105 111-6-45 25-102 85-123Z" stroke="currentColor" stroke-width="1"/>
        <path d="M218 241c-65-25-96-74-86-115 45 3 94 45 100 108Z" stroke="currentColor" stroke-width="1"/>
        <path d="M260 210v230" stroke="currentColor" stroke-width="1"/>
    </svg>

    <div class="container why__layout">
        <div class="why__intro">
            <x-section-heading
                light
                eyebrow="Why Ina Buket"
                title="Detail Kecil,"
                accent="Kesan Besar"
                description="Kami percaya hadiah yang baik bukan hanya indah dilihat, tetapi juga terasa personal dan dibuat dengan sepenuh hati."
            />

            <a class="btn btn--light" href="#produk" data-scroll>
                Lihat Koleksi
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>

            <div class="why__location">
                <span class="why__location-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" stroke="currentColor" stroke-width="1.3"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.3"/></svg>
                </span>
                <span>
                    <small>Berbasis di</small>
                    <strong>{{ $brand['location'] }}</strong>
                </span>
            </div>
        </div>

        <ol class="why__list">
            @foreach ($advantages as $index => $advantage)
                <li class="why__item" data-reveal data-reveal-delay="{{ $index + 1 }}">
                    <span class="why__number">0{{ $index + 1 }}</span>
                    <div class="why__item-content">
                        <h3>{{ $advantage['title'] }}</h3>
                        <p>{{ $advantage['description'] }}</p>
                    </div>
                    <span class="why__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" focusable="false">
                            <path d="M12 20c-5-3.2-7.5-6.2-7.5-9.4A4.1 4.1 0 0 1 12 7.6a4.1 4.1 0 0 1 7.5 3c0 3.2-2.5 6.2-7.5 9.4Z" stroke="currentColor" stroke-width="1.2"/>
                        </svg>
                    </span>
                </li>
            @endforeach
        </ol>
    </div>
</section>
