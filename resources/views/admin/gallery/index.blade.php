@extends('layouts.admin')

@section('title', 'Kelola Galeri Foto | INA BUKET')
@section('page_title', 'Galeri Foto')

@section('content')
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Portofolio Visual</p>
            <h1>Galeri <em>Karya Buket</em></h1>
            <p>Unggah foto karya terbaru, atur caption, atau ubah proporsi tampilan masonry pada section Galeri.</p>
        </div>
    </header>

    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="bo-panel bo-form">
        @csrf
        <div class="bo-panel__head">
            <div>
                <h2>+ Tambah Foto Galeri Baru</h2>
                <p>Foto yang diunggah akan langsung tampil di grid galeri dan bisa diklik untuk zoom lightbox.</p>
            </div>
        </div>

        <div class="bo-form-grid">
            <div class="form-field">
                <label for="caption">Judul / Caption *</label>
                <input type="text" id="caption" name="caption" value="{{ old('caption') }}" placeholder="Contoh: Dusty Rose Dream" required>
            </div>
            <div class="form-field">
                <label for="variant">Proporsi Layout *</label>
                <select id="variant" name="variant">
                    @foreach ($variants as $val => $label)
                        <option value="{{ $val }}" @selected(old('variant', 'square') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="image_file">File Foto *</label>
                <input type="file" id="image_file" name="image_file" accept="image/png,image/jpeg,image/webp" required>
            </div>
            <div class="form-field">
                <label for="sort_order">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $items->count() + 1) }}" min="0" max="999">
            </div>
        </div>

        <div class="bo-form-actions">
            <button type="submit" class="btn btn--primary btn--sm">Unggah ke Galeri</button>
        </div>
    </form>

    <div class="bo-card-grid bo-card-grid--compact">
        @foreach ($items as $item)
            <article class="bo-item-card {{ $item->is_active ? '' : 'is-muted' }}">
                <div class="bo-item-card__media">
                    <img src="{{ $item->image_url }}" alt="{{ $item->alt ?? $item->caption }}" loading="lazy">
                    <span class="bo-pill {{ $item->is_active ? 'bo-pill--ok' : 'bo-pill--off' }}">
                        {{ $item->is_active ? 'Aktif' : 'Sembunyi' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('admin.gallery.update', $item) }}" enctype="multipart/form-data" class="bo-inline-edit">
                    @csrf
                    @method('PUT')
                    <div class="form-field">
                        <label>Caption</label>
                        <input type="text" name="caption" value="{{ $item->caption }}" required>
                    </div>
                    <div class="bo-inline-row">
                        <div class="form-field">
                            <label>Proporsi</label>
                            <select name="variant">
                                @foreach ($variants as $val => $label)
                                    <option value="{{ $val }}" @selected($item->variant === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label>Urutan</label>
                            <input type="number" name="sort_order" value="{{ $item->sort_order }}" min="0">
                        </div>
                    </div>
                    <div class="form-field">
                        <label>Ganti Foto (opsional)</label>
                        <input type="file" name="image_file" accept="image/png,image/jpeg,image/webp">
                    </div>
                    <label class="bo-check-inline">
                        <input type="checkbox" name="is_active" value="1" @checked($item->is_active)>
                        Tampilkan di beranda
                    </label>
                    <div class="bo-item-card__foot">
                        <button type="submit" class="btn btn--outline btn--sm">Simpan</button>
                        <button
                            type="submit"
                            form="delete-gallery-{{ $item->id }}"
                            class="btn btn--danger btn--sm"
                        >Hapus</button>
                    </div>
                </form>
                <form id="delete-gallery-{{ $item->id }}" method="POST" action="{{ route('admin.gallery.destroy', $item) }}" data-confirm="Hapus foto galeri '{{ $item->caption }}'?">
                    @csrf
                    @method('DELETE')
                </form>
            </article>
        @endforeach
    </div>
@endsection
