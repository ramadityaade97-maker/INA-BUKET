@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Custom Section' : 'Buat Custom Section').' | INA BUKET')
@section('page_title', $isEdit ? 'Edit Custom Section' : 'Buat Custom Section')

@section('content')
    <a class="admin-back" href="{{ route('admin.sections.index') }}">&larr; Kembali ke daftar custom section</a>

    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Section Builder</p>
            <h1>{{ $isEdit ? 'Edit' : 'Buat' }} <em>Custom Section</em></h1>
            <p>Susun section tambahan dengan bebas — pilih gaya tampilan, warna latar, dan posisi kemunculannya di beranda.</p>
        </div>
    </header>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.sections.update', $section) : route('admin.sections.store') }}"
        enctype="multipart/form-data"
        class="bo-panel bo-form"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="bo-form-grid">
            <div class="form-field">
                <label for="eyebrow">Label Kecil (Eyebrow)</label>
                <input type="text" id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $section->eyebrow) }}" placeholder="Contoh: Edisi Terbatas">
            </div>
            <div class="form-field">
                <label for="position">Posisi di Beranda *</label>
                <select id="position" name="position">
                    @foreach ($positions as $val => $label)
                        <option value="{{ $val }}" @selected(old('position', $section->position) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-field">
                <label for="title">Judul Utama *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $section->title) }}" placeholder="Contoh: Paket Spesial" required>
            </div>
            <div class="form-field">
                <label for="accent">Kata Aksen (Italic)</label>
                <input type="text" id="accent" name="accent" value="{{ old('accent', $section->accent) }}" placeholder="Contoh: Musim Wisuda">
            </div>

            <div class="form-field">
                <label for="layout">Gaya Layout *</label>
                <select id="layout" name="layout">
                    @foreach ($layouts as $val => $label)
                        <option value="{{ $val }}" @selected(old('layout', $section->layout) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="theme">Tema Warna Latar *</label>
                <select id="theme" name="theme">
                    @foreach ($themes as $val => $label)
                        <option value="{{ $val }}" @selected(old('theme', $section->theme) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-field form-field--full">
                <label for="body">Isi Konten / Deskripsi</label>
                <textarea id="body" name="body" rows="5" placeholder="Tulis penjelasan promo, daftar poin (tiap baris baru tampil rapi), atau informasi tambahan...">{{ old('body', $section->body) }}</textarea>
                <p class="form-hint">Baris baru akan ditampilkan rapi sebagai paragraf terpisah.</p>
            </div>

            <div class="form-field">
                <label for="cta_label">Teks Tombol CTA (Opsional)</label>
                <input type="text" id="cta_label" name="cta_label" value="{{ old('cta_label', $section->cta_label) }}" placeholder="Contoh: Pesan Paket Ini">
            </div>
            <div class="form-field">
                <label for="cta_url">Link Tujuan Tombol</label>
                <input type="text" id="cta_url" name="cta_url" value="{{ old('cta_url', $section->cta_url) }}" placeholder="Contoh: /pesan atau https://wa.me/...">
            </div>

            <div class="form-field form-field--full">
                <label for="image_file">Gambar Pendukung (Opsional, direkomendasikan untuk layout Split)</label>
                @if ($imageUrl)
                    <div class="bo-image-preview">
                        <img src="{{ $imageUrl }}" alt="{{ $section->title }}">
                        <label class="bo-check-inline">
                            <input type="checkbox" name="remove_image" value="1">
                            Hapus gambar ini
                        </label>
                    </div>
                @endif
                <input type="file" id="image_file" name="image_file" accept="image/png,image/jpeg,image/webp">
            </div>

            <div class="form-field">
                <label for="sort_order">Urutan Tampil</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $section->sort_order ?? 1) }}" min="0" max="999">
            </div>

            <div class="form-field bo-field-switch">
                <label class="bo-switch">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $section->is_active ?? true))>
                    <span class="bo-switch__track" aria-hidden="true"></span>
                    <span>
                        <strong>Aktifkan section ini</strong>
                        <small>Langsung tampil di beranda sesuai posisi yang dipilih.</small>
                    </span>
                </label>
            </div>
        </div>

        <div class="bo-form-actions">
            <button type="submit" class="btn btn--primary">{{ $isEdit ? 'Simpan Perubahan' : 'Publikasikan Section' }}</button>
            <a class="btn btn--outline" href="{{ route('admin.sections.index') }}">Batal</a>
        </div>
    </form>
@endsection
