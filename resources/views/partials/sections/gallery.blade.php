<section class="section gallery" id="galeri">
    <div class="container">
        <div class="gallery__head">
            <x-section-heading
                center
                eyebrow="Galeri"
                title="Little Moments,"
                accent="Beautifully Wrapped"
                description="Sekilas momen dan rangkaian yang dibuat di Ina Buket. Klik foto untuk melihat lebih dekat."
            />

            <a class="text-link gallery__instagram" href="{{ $brand['instagram_url'] }}" target="_blank" rel="noopener" data-reveal>
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1"/></svg>
                Lihat lebih banyak di {{ $brand['instagram'] }}
            </a>
        </div>

        <div class="gallery__grid" data-gallery>
            @foreach ($gallery as $item)
                <button
                    class="gallery__item gallery__item--{{ $item['variant'] }}"
                    type="button"
                    data-gallery-item
                    data-index="{{ $loop->index }}"
                    data-full="{{ $item['image_url'] }}"
                    data-caption="{{ $item['caption'] }}"
                    data-alt="{{ $item['alt'] }}"
                    aria-label="Buka foto {{ $item['caption'] }}"
                >
                    <img
                        src="{{ $item['image_url'] }}"
                        alt="{{ $item['alt'] }}"
                        loading="lazy"
                        decoding="async"
                    >
                    <span class="gallery__overlay">
                        <span class="gallery__caption">{{ $item['caption'] }}</span>
                        <span class="gallery__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.4"/><path d="m16 16 4 4M11 8v6M8 11h6" stroke="currentColor" stroke-width="1.4"/></svg>
                        </span>
                    </span>
                </button>
            @endforeach
        </div>
    </div>
</section>
