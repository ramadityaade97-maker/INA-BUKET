<section class="section order" id="cara-pesan">
    <div class="container">
        <x-section-heading
            center
            eyebrow="How to Order"
            title="Pesan dalam"
            accent="Lima Langkah"
            description="Prosesnya sederhana. Mulai dari memilih buket, lalu diskusikan detailnya bersama admin."
        />

        <ol class="steps">
            @foreach ($steps as $index => $step)
                <li class="step" data-reveal data-reveal-delay="{{ $index + 1 }}">
                    <span class="step__number">0{{ $index + 1 }}</span>
                    <div class="step__body">
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['description'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>

        <div class="order__cta" data-reveal>
            <span class="order__cta-orb order__cta-orb--one" aria-hidden="true"></span>
            <span class="order__cta-orb order__cta-orb--two" aria-hidden="true"></span>
            <div class="order__cta-content">
                <p class="eyebrow">Ready when you are</p>
                <h3>Siap membuat momenmu lebih berkesan?</h3>
                <p>Ceritakan ide, warna favorit, dan tanggal kebutuhanmu. Admin akan membantu menyusun buket yang tepat.</p>
                <div class="order__cta-actions">
                    <a class="btn btn--light" href="{{ route('order.create') }}">
                        Isi Form Pemesanan
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a class="btn btn--ghost-light" href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>
            <span class="order__cta-mark" aria-hidden="true">Ina<br>Buket</span>
        </div>
    </div>
</section>
