<section class="section about" id="tentang">
    <div class="container about__grid">
        <div class="about__media" data-reveal>
            <span class="about__outline" aria-hidden="true"></span>
            <figure class="about__main">
                <img
                    src="{{ asset('images/about-atelier.jpg') }}"
                    alt="Meja kerja florist dengan rangkaian bunga, pita, dan kertas wrapping"
                    loading="lazy"
                    decoding="async"
                >
            </figure>
            <figure class="about__inset">
                <img
                    src="{{ asset('images/product-gift.jpg') }}"
                    alt="Gift bouquet dalam box dengan bunga dan pita satin"
                    loading="lazy"
                    decoding="async"
                >
            </figure>
            <div class="about__stamp" aria-hidden="true">
                <span class="about__stamp-small">Est.</span>
                <span class="about__stamp-big">Bali</span>
                <span class="about__stamp-small">Flower atelier</span>
            </div>
        </div>

        <div class="about__content">
            <x-section-heading
                eyebrow="Tentang Kami"
                title="More Than Just"
                accent="a Bouquet"
                description="Ina Buket hadir untuk membantu kamu menyampaikan perasaan melalui rangkaian buket yang dibuat dengan penuh perhatian, kreativitas, dan cinta."
            />

            <div class="about__text" data-reveal>
                <p>
                    Setiap buket dirangkai dengan pendekatan personal. Warna, bunga, dan detail
                    disesuaikan dengan cerita di balik hadiahnya. Bukan sekadar produk, tetapi
                    cara untuk membuat seseorang merasa diperhatikan.
                </p>
                <p>
                    Berbasis di Sesetan, Denpasar Selatan, Ina Buket melayani pemesanan buket
                    custom untuk ulang tahun, wisuda, anniversary, atau sekadar kejutan kecil
                    di hari biasa.
                </p>
            </div>

            <ul class="about__list" data-reveal>
                <li>
                    <span class="about__check" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.6"/></svg>
                    </span>
                    Dirangkai dengan penuh perhatian
                </li>
                <li>
                    <span class="about__check" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.6"/></svg>
                    </span>
                    Bisa custom sesuai keinginan
                </li>
                <li>
                    <span class="about__check" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.6"/></svg>
                    </span>
                    Untuk momen kecil maupun besar
                </li>
            </ul>

            <div class="about__bottom" data-reveal>
                <div class="about__signature">
                    <span class="about__signature-name">Ina Buket</span>
                    <span class="about__signature-role">Founder &amp; floral designer</span>
                </div>
                <a class="btn btn--outline" href="#cara-pesan" data-scroll>
                    Cara Pesan
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>

            <p class="about__location" data-reveal>
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                {{ $brand['location'] }}
            </p>
        </div>
    </div>
</section>
