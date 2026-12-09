@extends('layouts.admin')

@section('title', 'Pengaturan Form Pesan | INA BUKET')
@section('page_title', 'Form Pesan')

@section('content')
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Halaman Pesan Sekarang (/pesan)</p>
            <h1>Kustomisasi <em>Form Pemesanan</em></h1>
            <p>Ubah judul halaman, daftar pilihan anggaran, dan chip inspirasi desain cepat yang dilihat pelanggan saat memesan buket.</p>
        </div>
        <a class="btn btn--outline btn--sm" href="{{ route('order.create') }}" target="_blank" rel="noopener">Pratinjau /pesan &rarr;</a>
    </header>

    <form method="POST" action="{{ route('admin.order-form.update') }}" class="bo-panel bo-form">
        @csrf
        @method('PUT')

        <div class="bo-form-grid">
            <div class="form-field">
                <label for="order_eyebrow">Label Kecil (Eyebrow)</label>
                <input type="text" id="order_eyebrow" name="order_eyebrow" value="{{ old('order_eyebrow', $settings['order_eyebrow']) }}">
            </div>
            <div class="form-field">
                <label for="order_heading">Judul Utama *</label>
                <input type="text" id="order_heading" name="order_heading" value="{{ old('order_heading', $settings['order_heading']) }}" required>
            </div>
            <div class="form-field">
                <label for="order_heading_accent">Kata Aksen (Italic Rose)</label>
                <input type="text" id="order_heading_accent" name="order_heading_accent" value="{{ old('order_heading_accent', $settings['order_heading_accent']) }}">
            </div>
            <div class="form-field form-field--full">
                <label for="order_lead">Kalimat Pengantar *</label>
                <textarea id="order_lead" name="order_lead" rows="2" required>{{ old('order_lead', $settings['order_lead']) }}</textarea>
            </div>

            <div class="form-field">
                <label for="budgets_text">Daftar Pilihan Anggaran (1 opsi per baris) *</label>
                <textarea id="budgets_text" name="budgets_text" rows="7" required>{{ old('budgets_text', $budgetsText) }}</textarea>
                <p class="form-hint">Setiap baris otomatis menjadi tombol chip pilihan anggaran di halaman Pesan Sekarang.</p>
            </div>

            <div class="form-field">
                <label for="quick_notes_text">Chip Inspirasi Desain Cepat (1 chip per baris)</label>
                <textarea id="quick_notes_text" name="quick_notes_text" rows="7">{{ old('quick_notes_text', $quickNotesText) }}</textarea>
                <p class="form-hint">Muncul sebagai tombol "+ ..." di atas kolom Detail Desain agar pelanggan mudah memilih inspirasi.</p>
            </div>
        </div>

        <div class="bo-form-actions">
            <button type="submit" class="btn btn--primary">Simpan Pengaturan Form Pesan</button>
        </div>
    </form>
@endsection
