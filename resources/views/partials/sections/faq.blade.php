<section class="section faq" id="faq">
    <div class="container faq__layout">
        <div class="faq__intro">
            <x-section-heading
                eyebrow="Pertanyaan Umum"
                title="Hal yang Sering"
                accent="Ditanyakan"
                description="Masih ada hal yang ingin dipastikan sebelum memesan? Berikut jawaban singkat untuk pertanyaan yang paling sering ditanyakan pelanggan."
            />

            <a class="btn btn--outline" href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">
                Tanya Langsung via WhatsApp
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>

        <div class="faq__list">
            @foreach ($faqs as $index => $faq)
                <details class="faq__item" @if ($index === 0) open @endif data-reveal>
                    <summary class="faq__question">
                        <span>{{ $faq->question }}</span>
                        <span class="faq__plus" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false">
                                <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </summary>
                    <div class="faq__answer">
                        <p>{{ $faq->answer }}</p>
                    </div>
                </details>
            @endforeach
        </div>
    </div>
</section>
