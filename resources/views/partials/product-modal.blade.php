<dialog class="product-dialog" id="product-dialog" aria-labelledby="product-dialog-title" data-product-dialog>
    <div class="product-dialog__panel">
        <button class="product-dialog__close" type="button" aria-label="Tutup detail produk" data-product-close>
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.5"/></svg>
        </button>

        <div class="product-dialog__media">
            <img src="{{ asset('images/product-flower.jpg') }}" alt="" data-product-image>
            <span class="product-dialog__media-tag" data-product-category></span>
        </div>

        <div class="product-dialog__body">
            <p class="eyebrow">Detail koleksi</p>
            <h2 class="product-dialog__title" id="product-dialog-title" data-product-name></h2>
            <p class="product-dialog__description" data-product-description></p>

            <div class="product-dialog__meta">
                <div>
                    <span>Harga</span>
                    <strong data-product-price></strong>
                </div>
                <p>Harga final menyesuaikan desain, bunga, ukuran, dan detail permintaan.</p>
            </div>

            <a class="btn btn--primary btn--block" href="{{ route('order.create') }}" data-product-order>
                Isi Form Pesanan
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>

            <p class="product-dialog__help">
                Ingin menyesuaikan warna atau menambahkan detail?
                <a href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">Tanya admin</a>.
            </p>
        </div>
    </div>
</dialog>
