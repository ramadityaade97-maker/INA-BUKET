@extends('layouts.app')

@section('title', 'Form Pemesanan | INA BUKET')
@section('meta_description', 'Isi form pemesanan Ina Buket untuk flower bouquet, money bouquet, snack bouquet, graduation bouquet, custom bouquet, atau gift bouquet. Pesanan diteruskan ke WhatsApp admin.')
@section('robots', 'noindex, follow')

@section('content')
    <section class="order-page" id="pesan">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Form Pemesanan</span>
            </nav>

            <header class="order-page__head" data-reveal data-order-head>
                <p class="eyebrow">Form Pemesanan</p>
                <h1>Ceritakan <em>Buket Impianmu</em></h1>
                <p>
                    Isi detail di bawah ini, lalu lanjutkan ke WhatsApp agar admin dapat mengonfirmasi
                    ketersediaan, harga final, dan jadwal pengerjaannya.
                </p>

                <ol class="order-page__steps">
                    <li><span>01</span>Isi detail pesanan</li>
                    <li><span>02</span>Pesanan tersimpan</li>
                    <li><span>03</span>Konfirmasi via WhatsApp</li>
                </ol>
            </header>

            <form
                method="POST"
                action="{{ route('order.store') }}"
                class="order-form"
                data-order-form
                @if (config('inabuket.static_export'))
                    data-static-order="true"
                    data-whatsapp-number="{{ preg_replace('/\D+/', '', (string) config('inabuket.whatsapp')) }}"
                @endif
            >
                @unless (config('inabuket.static_export'))
                    @csrf
                @endunless

                <div class="hp-field" aria-hidden="true">
                    <label for="company_website">Jangan diisi</label>
                    <input type="text" id="company_website" name="company_website" tabindex="-1" autocomplete="off">
                </div>

                <div class="order-form__layout">
                    <div class="order-form__main">
                        <fieldset class="form-block">
                            <legend class="visually-hidden">Data Pemesan</legend>
                            <div class="form-block__head" aria-hidden="true">
                                <span class="form-block__number">01</span>
                                <h2 class="form-block__title">Data Pemesan</h2>
                            </div>

                            <div class="form-grid">
                                <div class="form-field">
                                    <label for="customer_name">Nama lengkap <span aria-hidden="true">*</span></label>
                                    <input
                                        type="text"
                                        id="customer_name"
                                        name="customer_name"
                                        value="{{ old('customer_name') }}"
                                        autocomplete="name"
                                        placeholder="Contoh: Ayu Lestari"
                                        required
                                        @error('customer_name') aria-invalid="true" aria-describedby="customer_name_error" @enderror
                                    >
                                    @error('customer_name')
                                        <p class="form-error" id="customer_name_error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-field">
                                    <label for="whatsapp">Nomor WhatsApp <span aria-hidden="true">*</span></label>
                                    <input
                                        type="tel"
                                        id="whatsapp"
                                        name="whatsapp"
                                        value="{{ old('whatsapp') }}"
                                        inputmode="tel"
                                        autocomplete="tel"
                                        placeholder="0812 3456 7890"
                                        required
                                        @error('whatsapp') aria-invalid="true" aria-describedby="whatsapp_error" @enderror
                                    >
                                    @error('whatsapp')
                                        <p class="form-error" id="whatsapp_error">{{ $message }}</p>
                                    @else
                                        <p class="form-hint">Gunakan nomor yang aktif di WhatsApp.</p>
                                    @enderror
                                </div>

                                <div class="form-field form-field--full">
                                    <label for="email">Email <span class="form-optional">(opsional)</span></label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        autocomplete="email"
                                        placeholder="nama@email.com"
                                        @error('email') aria-invalid="true" aria-describedby="email_error" @enderror
                                    >
                                    @error('email')
                                        <p class="form-error" id="email_error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="form-block">
                            <legend class="visually-hidden">Pilih Buket</legend>
                            <div class="form-block__head" aria-hidden="true">
                                <span class="form-block__number">02</span>
                                <h2 class="form-block__title">Pilih Buket</h2>
                            </div>

                            <div class="product-picker" role="radiogroup" aria-label="Pilih jenis buket">
                                @foreach ($products as $product)
                                    <label class="product-option">
                                        <input
                                            type="radio"
                                            name="product"
                                            value="{{ $product['slug'] }}"
                                            data-name="{{ $product['name'] }}"
                                            data-price="{{ $product['price_label'] }}"
                                            data-image="{{ $product['image_url'] }}"
                                            @checked(old('product', $selectedProduct) === $product['slug'])
                                            required
                                        >
                                        <span class="product-option__media">
                                            <img src="{{ $product['image_url'] }}" alt="{{ $product['alt'] }}" loading="lazy" decoding="async">
                                        </span>
                                        <span class="product-option__body">
                                            <strong>{{ $product['name'] }}</strong>
                                            <small>{{ $product['price_label'] }}</small>
                                        </span>
                                        <span class="product-option__check" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" focusable="false">
                                                <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            @error('product')
                                <p class="form-error">{{ $message }}</p>
                            @enderror

                            <div class="form-grid form-grid--three">
                                <div class="form-field">
                                    <label for="quantity">Jumlah buket <span aria-hidden="true">*</span></label>
                                    <input
                                        type="number"
                                        id="quantity"
                                        name="quantity"
                                        value="{{ old('quantity', 1) }}"
                                        min="1"
                                        max="50"
                                        inputmode="numeric"
                                        required
                                        @error('quantity') aria-invalid="true" aria-describedby="quantity_error" @enderror
                                    >
                                    @error('quantity')
                                        <p class="form-error" id="quantity_error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-field">
                                    <label for="event_date">Tanggal acara <span class="form-optional">(opsional)</span></label>
                                    <input
                                        type="date"
                                        id="event_date"
                                        name="event_date"
                                        value="{{ old('event_date') }}"
                                        min="{{ now()->toDateString() }}"
                                        @error('event_date') aria-invalid="true" aria-describedby="event_date_error" @enderror
                                    >
                                    @error('event_date')
                                        <p class="form-error" id="event_date_error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="form-field">
                                    <label for="budget">Anggaran <span class="form-optional">(opsional)</span></label>
                                    <select
                                        id="budget"
                                        name="budget"
                                        @error('budget') aria-invalid="true" aria-describedby="budget_error" @enderror
                                    >
                                        @foreach ($budgets as $budget)
                                            <option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>
                                        @endforeach
                                    </select>
                                    @error('budget')
                                        <p class="form-error" id="budget_error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="form-block">
                            <legend class="visually-hidden">Pengambilan &amp; Detail Desain</legend>
                            <div class="form-block__head" aria-hidden="true">
                                <span class="form-block__number">03</span>
                                <h2 class="form-block__title">Pengambilan &amp; Detail Desain</h2>
                            </div>

                            <div class="choice-group" role="radiogroup" aria-label="Metode pengambilan">
                                <label class="choice-card">
                                    <input
                                        type="radio"
                                        name="delivery_method"
                                        value="pickup"
                                        data-delivery-label="Ambil sendiri"
                                        @checked(old('delivery_method', 'pickup') === 'pickup')
                                        required
                                    >
                                    <span class="choice-card__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" focusable="false">
                                            <path d="M4 9h16l-1.5 10.5h-13L4 9Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                                            <path d="M8.5 9V7a3.5 3.5 0 0 1 7 0v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                                        </svg>
                                    </span>
                                    <span class="choice-card__body">
                                        <strong>Ambil sendiri</strong>
                                        <small>Lokasi dikonfirmasi admin via WhatsApp.</small>
                                    </span>
                                </label>

                                <label class="choice-card">
                                    <input
                                        type="radio"
                                        name="delivery_method"
                                        value="delivery"
                                        data-delivery-label="Dikirim"
                                        @checked(old('delivery_method') === 'delivery')
                                        required
                                    >
                                    <span class="choice-card__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" focusable="false">
                                            <path d="M3 7h10v9H3zM13 10h4l3 3v3h-7z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                                            <circle cx="7" cy="18" r="1.6" stroke="currentColor" stroke-width="1.4"/>
                                            <circle cx="17" cy="18" r="1.6" stroke="currentColor" stroke-width="1.4"/>
                                        </svg>
                                    </span>
                                    <span class="choice-card__body">
                                        <strong>Dikirim</strong>
                                        <small>Area dan biaya pengiriman dikonfirmasi admin.</small>
                                    </span>
                                </label>
                            </div>
                            @error('delivery_method')
                                <p class="form-error">{{ $message }}</p>
                            @enderror

                            <div class="form-field form-field--full" data-address-field @if (old('delivery_method') !== 'delivery') hidden @endif>
                                <label for="address">Alamat pengiriman <span aria-hidden="true">*</span></label>
                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    placeholder="Nama jalan, nomor rumah, kelurahan, patokan..."
                                    @error('address') aria-invalid="true" aria-describedby="address_error" @enderror
                                >{{ old('address') }}</textarea>
                                @error('address')
                                    <p class="form-error" id="address_error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-field form-field--full">
                                <label for="design_notes">Detail desain yang diinginkan <span aria-hidden="true">*</span></label>
                                <textarea
                                    id="design_notes"
                                    name="design_notes"
                                    rows="5"
                                    maxlength="2000"
                                    placeholder="Contoh: nuansa dusty pink dan putih, bunga mawar, pita satin, kartu ucapan 'Happy Anniversary'."
                                    required
                                    @error('design_notes') aria-invalid="true" aria-describedby="design_notes_error" @enderror
                                >{{ old('design_notes') }}</textarea>
                                @error('design_notes')
                                    <p class="form-error" id="design_notes_error">{{ $message }}</p>
                                @else
                                    <p class="form-hint">Semakin detail, semakin mudah admin mewujudkan idemu.</p>
                                @enderror
                            </div>
                        </fieldset>

                        <div class="form-consent">
                            <label class="checkbox">
                                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required>
                                <span>
                                    Saya sudah memeriksa data di atas dan setuju pesanan ini diteruskan ke
                                    admin Ina Buket melalui WhatsApp.
                                </span>
                            </label>
                            @error('terms')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn--primary btn--block order-form__submit" data-order-submit>
                            <span data-submit-label>Simpan &amp; Lanjut ke WhatsApp</span>
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </button>

                        <p class="order-form__privacy">
                            Data hanya digunakan untuk memproses pesananmu. Harga dan jadwal belum final
                            sampai dikonfirmasi admin.
                        </p>
                    </div>

                    <aside class="order-summary" aria-label="Ringkasan pesanan">
                        <div class="order-summary__card" data-order-summary>
                            <p class="eyebrow">Ringkasan</p>

                            <div class="order-summary__product">
                                <img
                                    src="{{ $products->firstWhere('slug', $selectedProduct)['image_url'] ?? $products->first()['image_url'] }}"
                                    alt=""
                                    data-summary-image
                                >
                                <div>
                                    <strong data-summary-name>{{ $products->firstWhere('slug', $selectedProduct)['name'] ?? 'Pilih buket' }}</strong>
                                    <span data-summary-price>{{ $products->firstWhere('slug', $selectedProduct)['price_label'] ?? 'Harga menyesuaikan' }}</span>
                                </div>
                            </div>

                            <dl class="order-summary__list">
                                <div>
                                    <dt>Jumlah</dt>
                                    <dd data-summary-quantity>1 buket</dd>
                                </div>
                                <div>
                                    <dt>Tanggal acara</dt>
                                    <dd data-summary-date>Belum dipilih</dd>
                                </div>
                                <div>
                                    <dt>Pengambilan</dt>
                                    <dd data-summary-delivery>Ambil sendiri</dd>
                                </div>
                            </dl>

                            <p class="order-summary__note">
                                Harga final menyesuaikan bunga, ukuran, dan detail desain. Admin akan
                                mengonfirmasi melalui WhatsApp.
                            </p>

                            <div class="order-summary__help">
                                <span>Butuh bantuan?</span>
                                <a href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">Chat admin</a>
                            </div>
                        </div>

                        <ul class="order-summary__points">
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Pesanan tersimpan sebelum lanjut ke WhatsApp
                            </li>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Tidak ada pembayaran di website
                            </li>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Admin membalas pada jam operasional
                            </li>
                        </ul>

                        <div class="order-summary__contact">
                            <p>Ingin diskusi dulu sebelum mengisi form?</p>
                            <a class="text-link" href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">
                                Tanya admin via WhatsApp
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                        </div>
                    </aside>
                </div>
            </form>

            @if (config('inabuket.static_export'))
                <div class="order-success__inner" data-static-success hidden>
                    <span class="order-success__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" focusable="false">
                            <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>

                    <p class="eyebrow">Pesanan siap dikirim</p>
                    <h1>Terima kasih, <em data-static-name></em>.</h1>
                    <p class="order-success__lead">
                        Ringkasan pesananmu sudah disiapkan dengan kode <strong data-static-code></strong>.
                        Satu langkah lagi: lanjutkan ke WhatsApp agar admin dapat mengonfirmasi detail dan
                        harga final.
                    </p>

                    <div class="order-success__card">
                        <div class="order-success__card-head">
                            <div>
                                <span>Kode pesanan</span>
                                <strong data-static-code-card></strong>
                            </div>
                            <span class="status-badge status-badge--baru">Menunggu konfirmasi</span>
                        </div>

                        <dl class="order-success__details">
                            <div>
                                <dt>Produk</dt>
                                <dd data-static-product></dd>
                            </div>
                            <div>
                                <dt>Tanggal acara</dt>
                                <dd data-static-date></dd>
                            </div>
                            <div>
                                <dt>Anggaran</dt>
                                <dd data-static-budget></dd>
                            </div>
                            <div>
                                <dt>Pengambilan</dt>
                                <dd data-static-delivery></dd>
                            </div>
                            <div class="order-success__detail-full" data-static-address-wrap hidden>
                                <dt>Alamat</dt>
                                <dd data-static-address></dd>
                            </div>
                            <div class="order-success__detail-full">
                                <dt>Detail desain</dt>
                                <dd data-static-notes></dd>
                            </div>
                        </dl>

                        <a class="btn btn--primary btn--block" href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener" data-static-whatsapp>
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="btn-whatsapp-icon">
                                <path d="M19.05 4.91A9.82 9.82 0 0 0 12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.91-7.02ZM12.05 20.03h-.01a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.36c0-4.54 3.7-8.23 8.24-8.23 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.82c0 4.54-3.69 8.21-8.23 8.21Zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07s.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28Z"/>
                            </svg>
                            Lanjutkan ke WhatsApp
                        </a>

                        <p class="order-success__note">
                            Tombol di atas membuka WhatsApp dengan ringkasan pesananmu. Jika WhatsApp tidak
                            terbuka, hubungi admin melalui Instagram {{ $brand['instagram'] }} dan sebutkan
                            kode pesanan.
                        </p>
                    </div>

                    <div class="order-success__actions">
                        <button class="btn btn--outline" type="button" data-static-reset>Buat pesanan lain</button>
                        <a class="text-link" href="{{ route('home') }}">
                            Kembali ke beranda
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
