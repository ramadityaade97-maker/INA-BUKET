<dialog class="lightbox" id="lightbox" aria-label="Galeri foto Ina Buket" data-lightbox>
    <div class="lightbox__inner">
        <button class="lightbox__close" type="button" aria-label="Tutup galeri" data-lightbox-close>
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.5"/></svg>
        </button>

        <button class="lightbox__nav lightbox__nav--prev" type="button" aria-label="Foto sebelumnya" data-lightbox-prev>
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5 8 12l7 7" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
        </button>

        <figure class="lightbox__figure">
            <img src="{{ asset('images/hero-bouquet.jpg') }}" alt="" data-lightbox-image>
            <figcaption class="lightbox__caption">
                <span data-lightbox-caption></span>
                <span class="lightbox__counter" data-lightbox-counter></span>
            </figcaption>
        </figure>

        <button class="lightbox__nav lightbox__nav--next" type="button" aria-label="Foto berikutnya" data-lightbox-next>
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 5 7 7-7 7" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
        </button>
    </div>
</dialog>
