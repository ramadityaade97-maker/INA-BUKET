<section class="section testimonials" id="testimoni">
    <div class="container">
        <div class="testimonials__head">
            <x-section-heading
                eyebrow="Testimoni"
                title="Cerita dari"
                accent="Pelanggan"
                description="Ruang ini disiapkan untuk ulasan asli pelanggan Ina Buket. Tidak ada ulasan fiktif di website ini."
            />

            <span class="testimonials__badge" data-reveal>
                <span class="testimonials__badge-dot" aria-hidden="true"></span>
                Slot ulasan asli
            </span>
        </div>

        <div class="testimonials__grid">
            @foreach ($testimonials as $index => $testimonial)
                <figure class="testimonial-card {{ ! empty($testimonial['featured']) ? 'testimonial-card--featured' : '' }}" data-reveal data-reveal-delay="{{ $index + 1 }}">
                    <div class="testimonial-card__top">
                        <svg class="testimonial-card__quote" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
                            <path d="M20 14c-7 3-11 8-11 15v5h12V22h-7c0-3 2-5 6-6v-2Zm20 0c-7 3-11 8-11 15v5h12V22h-7c0-3 2-5 6-6v-2Z"/>
                        </svg>
                        @if (! empty($testimonial['placeholder']))
                            <span class="testimonial-card__tag">Placeholder</span>
                        @endif
                    </div>
                    <blockquote>{{ $testimonial['quote'] }}</blockquote>
                    <figcaption>
                        <span class="testimonial-card__avatar" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false">
                                <path d="M12 21c-5.5-3.5-8-6.8-8-10.2A4.4 4.4 0 0 1 12 7.8a4.4 4.4 0 0 1 8 3c0 3.4-2.5 6.7-8 10.2Z" stroke="currentColor" stroke-width="1.2"/>
                            </svg>
                        </span>
                        <span class="testimonial-card__person">
                            <strong>{{ $testimonial['name'] }}</strong>
                            <small>{{ $testimonial['meta'] }}</small>
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <div class="testimonials__note" data-reveal>
            <p>
                <strong>Catatan:</strong> ulasan pelanggan akan ditambahkan hanya setelah mendapatkan izin.
                Kamu bisa menjadi yang pertama berbagi cerita.
            </p>
            <a class="text-link" href="{{ $brand['instagram_url'] }}" target="_blank" rel="noopener">
                Bagikan pengalamanmu
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</section>
