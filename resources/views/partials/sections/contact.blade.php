<section class="section contact" id="kontak">
    <div class="container">
        <div class="contact__panel" data-reveal>
            <span class="contact__glow" aria-hidden="true"></span>

            <div class="contact__content">
                <x-section-heading
                    light
                    eyebrow="Hubungi Ina Buket"
                    title="Mari Buat"
                    accent="Sesuatu yang Indah"
                    description="Punya ide buket atau ingin bertanya tentang pesanan? Admin Ina Buket siap membantu."
                />

                <ul class="contact__list">
                    <li>
                        <span class="contact__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M12 21c-5.5-3.5-8-6.8-8-10.2A4.4 4.4 0 0 1 12 7.8a4.4 4.4 0 0 1 8 3c0 3.4-2.5 6.7-8 10.2Z" stroke="currentColor" stroke-width="1.2"/></svg>
                        </span>
                        <div>
                            <small>Brand</small>
                            <strong>Ina Buket</strong>
                            <p>Handcrafted flower atelier</p>
                        </div>
                    </li>
                    <li>
                        <span class="contact__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" stroke="currentColor" stroke-width="1.3"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.3"/></svg>
                        </span>
                        <div>
                            <small>Lokasi</small>
                            <strong>{{ $brand['location'] }}</strong>
                            <a class="contact__inline-link" href="{{ $mapsUrl }}" target="_blank" rel="noopener">Buka area di Google Maps</a>
                        </div>
                    </li>
                    <li>
                        <span class="contact__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.3"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.3"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor"/></svg>
                        </span>
                        <div>
                            <small>Instagram</small>
                            <a class="contact__inline-link contact__inline-link--strong" href="{{ $brand['instagram_url'] }}" target="_blank" rel="noopener">{{ $brand['instagram'] }}</a>
                        </div>
                    </li>
                    <li>
                        <span class="contact__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.5L4 20l1.1-4.2A8.5 8.5 0 1 1 21 11.5Z" stroke="currentColor" stroke-width="1.3"/></svg>
                        </span>
                        <div>
                            <small>WhatsApp</small>
                            <a class="contact__inline-link contact__inline-link--strong" href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">Chat admin Ina Buket</a>
                            <p>Respons diberikan pada jam operasional.</p>
                        </div>
                    </li>
                </ul>

                <div class="contact__actions">
                    <a class="btn btn--light" href="{{ route('order.create') }}">
                        Isi Form Pemesanan
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a class="btn btn--ghost-light" href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>

            <div class="contact__side">
                <div class="contact-map-card">
                    <div class="contact-map" aria-hidden="true">
                        <span class="contact-map__block contact-map__block--one"></span>
                        <span class="contact-map__block contact-map__block--two"></span>
                        <span class="contact-map__block contact-map__block--three"></span>
                        <span class="contact-map__road contact-map__road--one"></span>
                        <span class="contact-map__road contact-map__road--two"></span>
                        <span class="contact-map__road contact-map__road--three"></span>
                        <span class="contact-map__water"></span>
                        <span class="contact-map__pin">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" stroke="currentColor" stroke-width="1.3"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.3"/></svg>
                        </span>
                        <span class="contact-map__label">Sesetan Denpasar Selatan</span>
                    </div>

                    <div class="contact-map-card__body">
                        <p class="eyebrow">Area layanan</p>
                        <h3>Sesetan, Denpasar Selatan</h3>
                        <p class="contact-map-card__place">Bali, Indonesia</p>
                        <a class="text-link" href="{{ $mapsUrl }}" target="_blank" rel="noopener">
                            Buka di Google Maps
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <p class="contact-map-card__note">
                            Alamat lengkap dan titik lokasi dikonfirmasi melalui WhatsApp sebelum berkunjung.
                        </p>
                    </div>
                </div>

                <a class="contact__social" href="{{ $brand['instagram_url'] }}" target="_blank" rel="noopener">
                    <span class="contact__social-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.3"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.3"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor"/></svg>
                    </span>
                    <span class="contact__social-text">
                        <small>Follow our journey</small>
                        <strong>{{ $brand['instagram'] }}</strong>
                    </span>
                    <svg class="contact__social-arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 17 17 7M8 7h9v9" stroke="currentColor" stroke-width="1.4" fill="none"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
