@extends('layouts.admin')

@section('title', 'Fitur, Promo & FAQ | INA BUKET')
@section('page_title', 'Fitur, Promo & FAQ')

@section('content')
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Fitur Modular Website</p>
            <h1>Kelola <em>Fitur, Promo &amp; FAQ</em></h1>
            <p>Nyalakan atau matikan section website, aktifkan pita promo di atas header, dan kelola daftar pertanyaan FAQ tanpa menyentuh kode.</p>
        </div>
        <a class="btn btn--outline btn--sm" href="{{ route('admin.sections.create') }}">+ Buat Custom Section Baru</a>
    </header>

    <div class="bo-two-col">
        {{-- Toggle On/Off Section & Fitur --}}
        <form method="POST" action="{{ route('admin.features.toggles') }}" class="bo-panel bo-form">
            @csrf
            @method('PUT')
            <div class="bo-panel__head">
                <div>
                    <h2>Sakelar Fitur &amp; Section</h2>
                    <p>Pilih fitur dan section yang ingin ditampilkan di website publik.</p>
                </div>
            </div>

            <div class="bo-switch-list">
                @foreach ($featureKeys as $key => $meta)
                    <label class="bo-switch bo-switch--card">
                        <input type="checkbox" name="{{ $key }}" value="1" @checked((bool) ($settings[$key] ?? $meta['default']))>
                        <span class="bo-switch__track" aria-hidden="true"></span>
                        <span>
                            <strong>{{ $meta['label'] }}</strong>
                            <small>{{ $meta['description'] }}</small>
                        </span>
                    </label>
                @endforeach
            </div>

            <div class="bo-form-actions">
                <button type="submit" class="btn btn--primary">Simpan Pengaturan Fitur</button>
            </div>
        </form>

        {{-- Pengaturan Banner Promo Atas --}}
        <form method="POST" action="{{ route('admin.features.promo') }}" class="bo-panel bo-form">
            @csrf
            @method('PUT')
            <div class="bo-panel__head">
                <div>
                    <h2>Banner Promo / Pengumuman Atas</h2>
                    <p>Pita pengumuman elegan yang muncul di bagian paling atas seluruh halaman.</p>
                </div>
            </div>

            <label class="bo-switch bo-switch--card">
                <input type="checkbox" name="show_promo_banner" value="1" @checked((bool) ($settings['show_promo_banner'] ?? false))>
                <span class="bo-switch__track" aria-hidden="true"></span>
                <span>
                    <strong>Aktifkan Banner Promo Atas</strong>
                    <small>Tampilkan pengumuman promo di atas menu navigasi.</small>
                </span>
            </label>

            <div class="bo-form-grid">
                <div class="form-field">
                    <label for="promo_badge">Badge Singkat</label>
                    <input type="text" id="promo_badge" name="promo_badge" value="{{ old('promo_badge', $settings['promo_badge']) }}" placeholder="Promo Spesial">
                </div>
                <div class="form-field">
                    <label for="promo_cta_label">Teks Link / Tombol</label>
                    <input type="text" id="promo_cta_label" name="promo_cta_label" value="{{ old('promo_cta_label', $settings['promo_cta_label']) }}" placeholder="Pesan Sekarang">
                </div>
                <div class="form-field form-field--full">
                    <label for="promo_text">Isi Teks Promo / Pengumuman *</label>
                    <textarea id="promo_text" name="promo_text" rows="2" required>{{ old('promo_text', $settings['promo_text']) }}</textarea>
                </div>
                <div class="form-field form-field--full">
                    <label for="promo_cta_url">Tujuan Link</label>
                    <input type="text" id="promo_cta_url" name="promo_cta_url" value="{{ old('promo_cta_url', $settings['promo_cta_url']) }}" placeholder="/pesan atau https://...">
                </div>
            </div>

            <div class="bo-form-actions">
                <button type="submit" class="btn btn--primary">Simpan Banner Promo</button>
            </div>
        </form>
    </div>

    {{-- Pengelola FAQ Interaktif --}}
    <section class="bo-panel" id="faq">
        <div class="bo-panel__head">
            <div>
                <h2>Kelola FAQ Interaktif (Accordion)</h2>
                <p>Tampil di beranda sebelum bagian Kontak ketika sakelar "Section FAQ Interaktif" aktif.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.features.faq.store') }}" class="bo-subform bo-form">
            @csrf
            <div class="bo-form-grid">
                <div class="form-field form-field--full">
                    <label for="faq_question">+ Tambah Pertanyaan Baru *</label>
                    <input type="text" id="faq_question" name="question" placeholder="Contoh: Apakah bisa request bunga segar tertentu?" required>
                </div>
                <div class="form-field form-field--full">
                    <label for="faq_answer">Jawaban *</label>
                    <textarea id="faq_answer" name="answer" rows="2" placeholder="Tuliskan jawaban lengkap untuk pelanggan..." required></textarea>
                </div>
            </div>
            <div class="bo-form-actions">
                <button type="submit" class="btn btn--primary btn--sm">Tambah FAQ</button>
            </div>
        </form>

        <div class="bo-stack">
            @foreach ($faqs as $faq)
                <div class="bo-faq-edit {{ $faq->is_active ? '' : 'is-muted' }}">
                    <form method="POST" action="{{ route('admin.features.faq.update', $faq) }}" class="bo-form">
                        @csrf
                        @method('PUT')
                        <div class="bo-form-grid">
                            <div class="form-field form-field--full">
                                <label>Pertanyaan</label>
                                <input type="text" name="question" value="{{ $faq->question }}" required>
                            </div>
                            <div class="form-field form-field--full">
                                <label>Jawaban</label>
                                <textarea name="answer" rows="2" required>{{ $faq->answer }}</textarea>
                            </div>
                        </div>
                        <div class="bo-inline-checks">
                            <label class="bo-check-inline">
                                <input type="checkbox" name="is_active" value="1" @checked($faq->is_active)>
                                Aktif
                            </label>
                            <label class="bo-inline-order">
                                Urutan:
                                <input type="number" name="sort_order" value="{{ $faq->sort_order }}" min="0">
                            </label>
                        </div>
                        <div class="bo-form-actions bo-form-actions--split">
                            <button type="submit" class="btn btn--outline btn--sm">Simpan</button>
                            <button type="submit" form="delete-faq-{{ $faq->id }}" class="btn btn--danger btn--sm">Hapus</button>
                        </div>
                    </form>
                    <form id="delete-faq-{{ $faq->id }}" method="POST" action="{{ route('admin.features.faq.destroy', $faq) }}" data-confirm="Hapus FAQ ini?">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @endforeach
        </div>
    </section>
@endsection
