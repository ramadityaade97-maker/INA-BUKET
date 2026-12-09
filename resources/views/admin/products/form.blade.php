@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Produk' : 'Tambah Produk').' | INA BUKET')
@section('page_title', $isEdit ? 'Edit Produk Buket' : 'Tambah Produk Buket')

@section('content')
    <a class="admin-back" href="{{ route('admin.products.index') }}">&larr; Kembali ke daftar produk</a>

    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Katalog Buket</p>
            <h1>{{ $isEdit ? 'Edit' : 'Tambah' }} <em>Produk Buket</em></h1>
        </div>
    </header>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
        enctype="multipart/form-data"
        class="bo-panel bo-form"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="bo-form-grid">
            <div class="form-field">
                <label for="name">Nama Produk Buket *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Pastel Rose Bouquet" required>
            </div>
            <div class="form-field">
                <label for="category_label">Kategori / Label Filter</label>
                <input type="text" id="category_label" name="category_label" value="{{ old('category_label', $product->category_label) }}" placeholder="Contoh: Flower Bouquet">
                <p class="form-hint">Kosongkan untuk mengikuti nama produk.</p>
            </div>
            <div class="form-field">
                <label for="price">Harga (Rp) <span class="form-optional">(kosongkan jika menyesuaikan)</span></label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="1000" placeholder="Contoh: 150000">
            </div>
            <div class="form-field">
                <label for="sort_order">Urutan Tampil</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 1) }}" min="0" max="999">
            </div>

            <div class="form-field form-field--full">
                <label for="description">Deskripsi Singkat *</label>
                <textarea id="description" name="description" rows="2" placeholder="Deskripsi singkat yang tampil di kartu produk..." required>{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="form-field form-field--full">
                <label for="long_description">Deskripsi Lengkap (Modal Detail &amp; Spotlight Pilih Buket)</label>
                <textarea id="long_description" name="long_description" rows="4" placeholder="Penjelasan detail isi buket, momen yang cocok, dan opsi custom...">{{ old('long_description', $product->long_description) }}</textarea>
            </div>

            <div class="form-field form-field--full">
                <label for="image_file">Upload Foto Produk</label>
                @if ($imageUrl)
                    <div class="bo-image-preview">
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}">
                        <span class="form-hint">Upload file baru untuk mengganti foto ini.</span>
                    </div>
                @endif
                <input type="file" id="image_file" name="image_file" accept="image/png,image/jpeg,image/webp">
                <p class="form-hint">Format JPG, PNG, atau WebP (maks. 4MB).</p>
            </div>

            <div class="form-field">
                <label for="alt">Teks Alt Foto (SEO)</label>
                <input type="text" id="alt" name="alt" value="{{ old('alt', $product->alt) }}" placeholder="Deskripsi singkat foto untuk aksesibilitas">
            </div>

            <div class="form-field bo-field-switch">
                <label class="bo-switch">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                    <span class="bo-switch__track" aria-hidden="true"></span>
                    <span>
                        <strong>Tampilkan di website</strong>
                        <small>Matikan untuk menyembunyikan sementara tanpa menghapus.</small>
                    </span>
                </label>
            </div>
        </div>

        <div class="bo-form-actions">
            <button type="submit" class="btn btn--primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Produk' }}</button>
            <a class="btn btn--outline" href="{{ route('admin.products.index') }}">Batal</a>
        </div>
    </form>
@endsection
