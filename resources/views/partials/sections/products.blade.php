<section class="section products" id="produk">
    <div class="container">
        <div class="products__head">
            <x-section-heading
                eyebrow="Koleksi Kami"
                title="A Bouquet for"
                accent="Every Moment"
                description="Pilih jenis buket yang paling sesuai dengan momen dan orang yang ingin kamu bahagiakan."
            />

            <div class="products__aside" data-reveal>
                <p>
                    Harga menyesuaikan desain, bunga, ukuran, dan detail permintaan.
                    Diskusikan kebutuhanmu agar admin dapat memberikan penawaran yang tepat.
                </p>
                <a class="text-link" href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">
                    Tanya admin
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>

        <div class="filter" role="group" aria-label="Filter kategori produk" data-filter-group>
            @foreach ($categories as $slug => $label)
                <button
                    class="filter__button {{ $loop->first ? 'is-active' : '' }}"
                    type="button"
                    data-filter="{{ $slug }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <p class="filter__status" aria-live="polite" data-filter-status>
            Menampilkan {{ $products->count() }} buket
        </p>

        <div class="products__grid" data-product-grid>
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        <p class="products__note" data-reveal>
            <span aria-hidden="true">✽</span>
            Belum menemukan yang cocok? Ina Buket bisa membuat desain custom sesuai idemu.
            <a href="{{ route('order.create', ['produk' => 'custom-bouquet']) }}">Ceritakan konsepmu</a>.
        </p>
    </div>
</section>
