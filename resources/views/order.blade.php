@extends('layouts.app')

@section('title', 'Form Pemesanan | INA BUKET')
@section('meta_description', 'Isi form pemesanan Ina Buket untuk flower bouquet, money bouquet, snack bouquet, graduation bouquet, custom bouquet, atau gift bouquet. Pesanan diteruskan ke WhatsApp admin.')
@section('robots', 'noindex, follow')

@section('content')
    @php
        $activeProductSlug = old('product', $selectedProduct);
        $activeProduct = $products->firstWhere('slug', $activeProductSlug) ?? $products->first();
        $selectedBudget = old('budget', $budgets[0] ?? 'Belum ditentukan');
        $quickNotes = $quickNotes ?? \App\Services\SiteContentService::DEFAULT_QUICK_NOTES;
    @endphp

    <section class="order-page" id="pesan">
        <div class="order-page__backdrop" aria-hidden="true">
            <span class="order-page__orb order-page__orb--one"></span>
            <span class="order-page__orb order-page__orb--two"></span>
        </div>

        <div class="container order-page__container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Form Pemesanan</span>
            </nav>

            <header class="order-head" data-order-head>
                <div class="order-head__title">
                    <p class="eyebrow">{{ $siteSettings['order_eyebrow'] ?? 'Form Pemesanan' }}</p>
                    <h1>
                        {{ $siteSettings['order_heading'] ?? 'Ceritakan' }}
                        @if (! empty($siteSettings['order_heading_accent']))
                            <em>{{ $siteSettings['order_heading_accent'] }}</em>
                        @endif
                    </h1>
                    <p class="order-head__lead">
                        {{ $siteSettings['order_lead'] ?? 'Pilih rangkaian favoritmu, ceritakan nuansa warna dan detail yang diinginkan, lalu lanjutkan ke WhatsApp agar admin dapat mengonfirmasi ketersediaan, harga final, dan jadwal pengerjaannya.' }}
                    </p>
                </div>

                <div class="order-head__panel">
                    <p class="order-head__panel-label">Alur Pemesanan Singkat</p>
                    <ol class="order-head__steps">
                        <li class="is-current">
                            <span class="order-head__step-num">01</span>
                            <div>
                                <strong>Pilih &amp; isi detail</strong>
                                <small>Tentukan buket, warna, dan tanggal.</small>
                            </div>
                        </li>
                        <li>
                            <span class="order-head__step-num">02</span>
                            <div>
                                <strong>Pesanan tercatat</strong>
                                <small>Ringkasan otomatis tersimpan rapi.</small>
                            </div>
                        </li>
                        <li>
                            <span class="order-head__step-num">03</span>
                            <div>
                                <strong>Konfirmasi WhatsApp</strong>
                                <small>Diskusi harga final bersama admin.</small>
                            </div>
                        </li>
                    </ol>
                </div>
            </header>

            <form
                method="POST"
                action="{{ route('order.store') }}"
                class="order-form"
                data-order-form
                @if (config('inabuket.static_export'))
                    data-static-order="true"
                    data-whatsapp-number="{{ $whatsappNumber ?? preg_replace('/\D+/', '', (string) config('inabuket.whatsapp')) }}"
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
                        {{-- 01: Data Pemesan --}}
                        <fieldset class="sheet">
                            <legend class="visually-hidden">Data Pemesan</legend>
                            <div class="sheet__head" aria-hidden="true">
                                <span class="sheet__index">01</span>
                                <div class="sheet__heading">
                                    <h2 class="sheet__title">Data Pemesan</h2>
                                    <p class="sheet__note">Nama dan nomor aktif agar admin mudah menghubungi kamu.</p>
                                </div>
                            </div>

                            <div class="sheet__body">
                                <div class="sheet-grid">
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
                            </div>
                        </fieldset>

                        {{-- 02: Pilih Buket --}}
                        <fieldset class="sheet sheet--bouquet">
                            <legend class="visually-hidden">Pilih Buket</legend>
                            <div class="sheet__head" aria-hidden="true">
                                <span class="sheet__index">02</span>
                                <div class="sheet__heading">
                                    <div class="sheet__title-row">
                                        <h2 class="sheet__title">Pilih Buket</h2>
                                        <span class="sheet__badge">{{ $products->count() }} Koleksi</span>
                                    </div>
                                    <p class="sheet__note">Pilih gaya rangkaian yang paling cocok — warna, bunga, dan pita selalu bisa disesuaikan.</p>
                                </div>
                            </div>

                            <div class="sheet__body">
                                <div class="bouquet-grid" role="radiogroup" aria-label="Pilih jenis buket">
                                    @foreach ($products as $product)
                                        @php
                                            $isSelected = $activeProductSlug === $product['slug'];
                                        @endphp
                                        <label class="bouquet-card {{ $isSelected ? 'is-selected' : '' }}" data-bouquet-card>
                                            <input
                                                type="radio"
                                                name="product"
                                                value="{{ $product['slug'] }}"
                                                data-name="{{ $product['name'] }}"
                                                data-price="{{ $product['price_label'] }}"
                                                data-image="{{ $product['image_url'] }}"
                                                data-description="{{ $product['long_description'] ?? $product['description'] }}"
                                                data-short-description="{{ $product['description'] }}"
                                                data-category="{{ $product['category_label'] ?? $product['name'] }}"
                                                @checked($isSelected)
                                                required
                                            >

                                            <span class="bouquet-card__media">
                                                <img
                                                    src="{{ $product['image_url'] }}"
                                                    alt="{{ $product['alt'] }}"
                                                    loading="lazy"
                                                    decoding="async"
                                                >
                                                <span class="bouquet-card__shine" aria-hidden="true"></span>
                                                <span class="bouquet-card__selected-pill" aria-hidden="true">Terpilih</span>
                                                <span class="bouquet-card__check" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none" focusable="false">
                                                        <path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>
                                            </span>

                                            <span class="bouquet-card__body">
                                                <strong class="bouquet-card__name">{{ $product['name'] }}</strong>
                                                <span class="bouquet-card__desc">{{ $product['description'] }}</span>
                                                <span class="bouquet-card__foot">
                                                    <small class="bouquet-card__price">{{ $product['price_label'] }}</small>
                                                    <span class="bouquet-card__cta" aria-hidden="true">
                                                        <span class="bouquet-card__cta-idle">Pilih</span>
                                                        <span class="bouquet-card__cta-active">Dipilih</span>
                                                    </span>
                                                </span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>

                                @error('product')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror

                                {{-- Live spotlight detail untuk buket terpilih --}}
                                @if ($activeProduct)
                                    <div class="bouquet-spotlight" data-bouquet-spotlight aria-live="polite">
                                        <div class="bouquet-spotlight__thumb">
                                            <img
                                                src="{{ $activeProduct['image_url'] }}"
                                                alt="{{ $activeProduct['alt'] }}"
                                                data-spotlight-image
                                            >
                                        </div>
                                        <div class="bouquet-spotlight__content">
                                            <div class="bouquet-spotlight__meta">
                                                <span class="bouquet-spotlight__kicker">Pilihanmu Saat Ini</span>
                                                <span class="bouquet-spotlight__custom">Bisa custom warna &amp; pita</span>
                                            </div>
                                            <h3 class="bouquet-spotlight__title" data-spotlight-name>{{ $activeProduct['name'] }}</h3>
                                            <p class="bouquet-spotlight__desc" data-spotlight-description>
                                                {{ $activeProduct['long_description'] ?? $activeProduct['description'] }}
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                {{-- Pengaturan jumlah, tanggal, dan anggaran --}}
                                <div class="bouquet-options">
                                    <div class="sheet-grid">
                                        <div class="form-field">
                                            <label for="quantity">Jumlah buket <span aria-hidden="true">*</span></label>
                                            <div class="qty-stepper" data-qty-stepper>
                                                <button
                                                    type="button"
                                                    class="qty-stepper__btn"
                                                    data-qty-dec
                                                    aria-label="Kurangi jumlah buket"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                                        <path d="M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                    </svg>
                                                </button>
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
                                                <button
                                                    type="button"
                                                    class="qty-stepper__btn"
                                                    data-qty-inc
                                                    aria-label="Tambah jumlah buket"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                                        <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            @error('quantity')
                                                <p class="form-error" id="quantity_error">{{ $message }}</p>
                                            @else
                                                <p class="form-hint">Maksimal 50 buket per formulir.</p>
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
                                            @else
                                                <p class="form-hint">Disarankan pesan H-2 untuk request khusus.</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-field form-field--full budget-field">
                                        <label for="budget">Perkiraan anggaran <span class="form-optional">(opsional)</span></label>
                                        <input
                                            type="hidden"
                                            id="budget"
                                            name="budget"
                                            value="{{ $selectedBudget }}"
                                            data-budget-input
                                        >
                                        <div class="budget-chips" role="group" aria-label="Pilih perkiraan anggaran">
                                            @foreach ($budgets as $budget)
                                                @php
                                                    $isBudgetActive = $selectedBudget === $budget;
                                                @endphp
                                                <button
                                                    type="button"
                                                    class="budget-chip {{ $isBudgetActive ? 'is-active' : '' }}"
                                                    data-budget-chip="{{ $budget }}"
                                                    aria-pressed="{{ $isBudgetActive ? 'true' : 'false' }}"
                                                >
                                                    {{ $budget }}
                                                </button>
                                            @endforeach
                                        </div>
                                        @error('budget')
                                            <p class="form-error" id="budget_error">{{ $message }}</p>
                                        @else
                                            <p class="form-hint">Membantu admin menyesuaikan ukuran dan komposisi bunga sesuai budgetmu.</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        {{-- 03: Pengambilan & Detail Desain --}}
                        <fieldset class="sheet">
                            <legend class="visually-hidden">Pengambilan &amp; Detail Desain</legend>
                            <div class="sheet__head" aria-hidden="true">
                                <span class="sheet__index">03</span>
                                <div class="sheet__heading">
                                    <h2 class="sheet__title">Pengambilan &amp; Detail Desain</h2>
                                    <p class="sheet__note">Semakin jelas idemu, semakin dekat hasilnya dengan bayanganmu.</p>
                                </div>
                            </div>

                            <div class="sheet__body">
                                <div class="modes" role="radiogroup" aria-label="Metode pengambilan">
                                    <label class="mode {{ old('delivery_method', 'pickup') === 'pickup' ? 'is-selected' : '' }}" data-mode-card>
                                        <input
                                            type="radio"
                                            name="delivery_method"
                                            value="pickup"
                                            data-delivery-label="Ambil sendiri"
                                            @checked(old('delivery_method', 'pickup') === 'pickup')
                                            required
                                        >
                                        <span class="mode__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" focusable="false">
                                                <path d="M6 8h12l-1 11H7L6 8Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                                <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                        <span class="mode__body">
                                            <span class="mode__top">
                                                <strong>Ambil sendiri</strong>
                                                <span class="mode__tag">Tanpa biaya</span>
                                            </span>
                                            <small>Lokasi atelier di Sesetan dikonfirmasi via WhatsApp.</small>
                                        </span>
                                        <span class="mode__mark" aria-hidden="true"></span>
                                    </label>

                                    <label class="mode {{ old('delivery_method') === 'delivery' ? 'is-selected' : '' }}" data-mode-card>
                                        <input
                                            type="radio"
                                            name="delivery_method"
                                            value="delivery"
                                            data-delivery-label="Dikirim"
                                            @checked(old('delivery_method') === 'delivery')
                                            required
                                        >
                                        <span class="mode__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" focusable="false">
                                                <path d="M3 7h11v9H3V7Zm11 3h4l3 3v3h-7v-6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                                <circle cx="7.5" cy="17.5" r="1.5" stroke="currentColor" stroke-width="1.6"/>
                                                <circle cx="17.5" cy="17.5" r="1.5" stroke="currentColor" stroke-width="1.6"/>
                                            </svg>
                                        </span>
                                        <span class="mode__body">
                                            <span class="mode__top">
                                                <strong>Dikirim</strong>
                                                <span class="mode__tag">Sesuai jarak</span>
                                            </span>
                                            <small>Area dan ongkir pengiriman dikonfirmasi admin.</small>
                                        </span>
                                        <span class="mode__mark" aria-hidden="true"></span>
                                    </label>
                                </div>
                                @error('delivery_method')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror

                                <div class="form-field form-field--full mode-address" data-address-field @if (old('delivery_method') !== 'delivery') hidden @endif>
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
                                    <div class="field-label-row">
                                        <label for="design_notes">Detail desain yang diinginkan <span aria-hidden="true">*</span></label>
                                        <span class="field-counter" data-notes-counter>0 / 2000</span>
                                    </div>

                                    <div class="note-chips" aria-label="Inspirasi cepat detail desain">
                                        <span class="note-chips__label">Tambahkan cepat:</span>
                                        @foreach ($quickNotes as $note)
                                            <button type="button" class="note-chip" data-note-chip="{{ $note }}">
                                                + {{ $note }}
                                            </button>
                                        @endforeach
                                    </div>

                                    <textarea
                                        id="design_notes"
                                        name="design_notes"
                                        rows="4"
                                        maxlength="2000"
                                        placeholder="Contoh: nuansa dusty pink dan putih, bunga mawar, pita satin, kartu ucapan 'Happy Anniversary'."
                                        required
                                        @error('design_notes') aria-invalid="true" aria-describedby="design_notes_error" @enderror
                                    >{{ old('design_notes') }}</textarea>
                                    @error('design_notes')
                                        <p class="form-error" id="design_notes_error">{{ $message }}</p>
                                    @else
                                        <p class="form-hint">Ceritakan warna, jenis bunga/isi, tulisan kartu ucapan, atau referensi yang kamu suka (min. 10 karakter).</p>
                                    @enderror
                                </div>
                            </div>
                        </fieldset>

                        <div class="order-submit-card">
                            <div class="consent">
                                <label class="consent__label">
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

                            <div class="order-form__action">
                                <button type="submit" class="btn btn--primary order-form__submit" data-order-submit>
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
                        </div>
                    </div>

                    <aside class="slip-wrap" aria-label="Ringkasan pesanan">
                        <div class="slip" data-order-summary>
                            <div class="slip__head">
                                <p class="eyebrow">Ringkasan Pesanan</p>
                                <span class="slip__stamp">
                                    <span class="slip__stamp-dot" aria-hidden="true"></span>
                                    Draf
                                </span>
                            </div>

                            <div class="slip__product">
                                <div class="slip__product-media">
                                    <img
                                        src="{{ $activeProduct['image_url'] ?? '' }}"
                                        alt="{{ $activeProduct['name'] ?? '' }}"
                                        data-summary-image
                                    >
                                </div>
                                <div class="slip__product-info">
                                    <span class="slip__product-kicker">Buket Terpilih</span>
                                    <strong data-summary-name>{{ $activeProduct['name'] ?? 'Pilih buket' }}</strong>
                                    <span class="slip__product-price" data-summary-price>{{ $activeProduct['price_label'] ?? 'Harga menyesuaikan' }}</span>
                                </div>
                            </div>

                            <dl class="slip__list">
                                <div class="slip__row">
                                    <dt>Jumlah</dt>
                                    <span class="slip__dots" aria-hidden="true"></span>
                                    <dd data-summary-quantity>{{ old('quantity', 1) }} buket</dd>
                                </div>
                                <div class="slip__row">
                                    <dt>Tanggal acara</dt>
                                    <span class="slip__dots" aria-hidden="true"></span>
                                    <dd data-summary-date>Belum dipilih</dd>
                                </div>
                                <div class="slip__row">
                                    <dt>Anggaran</dt>
                                    <span class="slip__dots" aria-hidden="true"></span>
                                    <dd data-summary-budget>{{ $selectedBudget }}</dd>
                                </div>
                                <div class="slip__row">
                                    <dt>Pengambilan</dt>
                                    <span class="slip__dots" aria-hidden="true"></span>
                                    <dd data-summary-delivery>{{ old('delivery_method') === 'delivery' ? 'Dikirim' : 'Ambil sendiri' }}</dd>
                                </div>
                            </dl>

                            <p class="slip__note">
                                Harga final menyesuaikan bunga, ukuran, dan detail desain. Admin akan
                                mengonfirmasi melalui WhatsApp.
                            </p>

                            <div class="slip__help">
                                <span>Butuh bantuan memilih?</span>
                                <a href="{{ $defaultWhatsappUrl }}" target="_blank" rel="noopener">Chat admin</a>
                            </div>
                        </div>

                        <ul class="slip-points">
                            <li>
                                <span class="slip-points__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                Pesanan tersimpan rapi sebelum lanjut ke WhatsApp
                            </li>
                            <li>
                                <span class="slip-points__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                Tanpa pembayaran langsung di website
                            </li>
                            <li>
                                <span class="slip-points__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                Bebas konsultasi warna &amp; komposisi bersama admin
                            </li>
                        </ul>

                        <div class="slip-invite">
                            <p>Ingin diskusi konsep dulu sebelum mengisi form?</p>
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
