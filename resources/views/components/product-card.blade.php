@props(['product'])

<article
    class="product-card"
    data-product-card
    data-category="{{ $product['category'] }}"
    data-reveal
>
    <div class="product-card__media">
        <img
            src="{{ $product['image_url'] }}"
            alt="{{ $product['alt'] }}"
            loading="lazy"
            decoding="async"
        >
        <span class="product-card__tag">{{ $product['category_label'] }}</span>
        <span class="product-card__shine" aria-hidden="true"></span>
    </div>

    <div class="product-card__body">
        <div class="product-card__intro">
            <h3 class="product-card__name">{{ $product['name'] }}</h3>
            <p class="product-card__description">{{ $product['description'] }}</p>
        </div>

        <div class="product-card__footer">
            <div class="product-card__price">
                <span>Harga</span>
                <strong>{{ $product['price_label'] }}</strong>
            </div>

            <div class="product-card__actions">
                <button
                    class="btn btn--outline btn--sm product-card__detail"
                    type="button"
                    data-product-modal-open
                    data-name="{{ $product['name'] }}"
                    data-category="{{ $product['category_label'] }}"
                    data-description="{{ $product['long_description'] }}"
                    data-price="{{ $product['price_label'] }}"
                    data-image="{{ $product['image_url'] }}"
                    data-alt="{{ $product['alt'] }}"
                    data-order="{{ $product['order_url'] }}"
                >
                    Detail
                </button>
                <a class="btn btn--primary btn--sm" href="{{ $product['order_url'] }}">
                    Pesan
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </div>
</article>
