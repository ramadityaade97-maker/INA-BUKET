@extends('layouts.admin')

@section('title', 'Kelola Testimoni | INA BUKET')
@section('page_title', 'Testimoni')

@section('content')
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Cerita Pelanggan</p>
            <h1>Testimoni <em>Pelanggan</em></h1>
            <p>Tambahkan ulasan asli pelanggan atau perbarui slot testimoni yang tampil di halaman beranda.</p>
        </div>
    </header>

    <form method="POST" action="{{ route('admin.testimonials.store') }}" class="bo-panel bo-form">
        @csrf
        <div class="bo-panel__head">
            <div>
                <h2>+ Tambah Testimoni Baru</h2>
                <p>Ulasan baru langsung ditandai sebagai testimoni asli (bukan placeholder).</p>
            </div>
        </div>

        <div class="bo-form-grid">
            <div class="form-field">
                <label for="name">Nama Pelanggan *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Ni Putu Sari" required>
            </div>
            <div class="form-field">
                <label for="meta">Momen / Jenis Buket</label>
                <input type="text" id="meta" name="meta" value="{{ old('meta') }}" placeholder="Contoh: Graduation Bouquet">
            </div>
            <div class="form-field form-field--full">
                <label for="quote">Isi Ulasan *</label>
                <textarea id="quote" name="quote" rows="3" placeholder="Tuliskan ulasan pelanggan di sini..." required>{{ old('quote') }}</textarea>
            </div>
            <div class="form-field">
                <label class="bo-check-inline">
                    <input type="checkbox" name="is_featured" value="1">
                    Jadikan kartu sorotan (latar hijau gelap)
                </label>
            </div>
        </div>

        <div class="bo-form-actions">
            <button type="submit" class="btn btn--primary btn--sm">Simpan Testimoni</button>
        </div>
    </form>

    <div class="bo-stack">
        @foreach ($testimonials as $testimonial)
            <article class="bo-panel {{ $testimonial->is_active ? '' : 'is-muted' }}">
                <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" class="bo-form">
                    @csrf
                    @method('PUT')
                    <div class="bo-form-grid">
                        <div class="form-field">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="name" value="{{ $testimonial->name }}" required>
                        </div>
                        <div class="form-field">
                            <label>Label / Momen</label>
                            <input type="text" name="meta" value="{{ $testimonial->meta }}">
                        </div>
                        <div class="form-field form-field--full">
                            <label>Isi Ulasan</label>
                            <textarea name="quote" rows="2" required>{{ $testimonial->quote }}</textarea>
                        </div>
                    </div>

                    <div class="bo-inline-checks">
                        <label class="bo-check-inline">
                            <input type="checkbox" name="is_active" value="1" @checked($testimonial->is_active)>
                            Aktif
                        </label>
                        <label class="bo-check-inline">
                            <input type="checkbox" name="is_featured" value="1" @checked($testimonial->is_featured)>
                            Sorotan (Gelap)
                        </label>
                        <label class="bo-check-inline">
                            <input type="checkbox" name="is_placeholder" value="1" @checked($testimonial->is_placeholder)>
                            Label Placeholder
                        </label>
                        <label class="bo-inline-order">
                            Urutan:
                            <input type="number" name="sort_order" value="{{ $testimonial->sort_order }}" min="0">
                        </label>
                    </div>

                    <div class="bo-form-actions bo-form-actions--split">
                        <button type="submit" class="btn btn--outline btn--sm">Simpan Perubahan</button>
                        <button type="submit" form="delete-testi-{{ $testimonial->id }}" class="btn btn--danger btn--sm">Hapus</button>
                    </div>
                </form>
                <form id="delete-testi-{{ $testimonial->id }}" method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" data-confirm="Hapus testimoni dari '{{ $testimonial->name }}'?">
                    @csrf
                    @method('DELETE')
                </form>
            </article>
        @endforeach
    </div>
@endsection
