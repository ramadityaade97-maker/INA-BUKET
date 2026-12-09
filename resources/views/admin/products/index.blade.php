@extends('layouts.admin')

@section('title', 'Kelola Produk Buket | INA BUKET')
@section('page_title', 'Produk Buket')

@section('content')
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Katalog Website &amp; Form Pesan</p>
            <h1>Produk <em>Buket</em></h1>
            <p>Tambah, ubah foto, atur harga, atau nonaktifkan produk buket. Perubahan otomatis muncul di Beranda dan halaman Pesan Sekarang.</p>
        </div>
        <a class="btn btn--primary btn--sm" href="{{ route('admin.products.create') }}">+ Tambah Buket Baru</a>
    </header>

    @if ($products->isEmpty())
        <div class="admin-empty">
            <h2>Belum ada produk buket</h2>
            <p>Mulai tambahkan produk buket pertama agar tampil di katalog website.</p>
            <a class="btn btn--primary btn--sm" href="{{ route('admin.products.create') }}">Tambah Buket</a>
        </div>
    @else
        <div class="bo-card-grid">
            @foreach ($products as $product)
                <article class="bo-item-card {{ $product->is_active ? '' : 'is-muted' }}">
                    <div class="bo-item-card__media">
                        <img src="{{ $product->image_url }}" alt="{{ $product->alt ?? $product->name }}" loading="lazy">
                        <span class="bo-pill {{ $product->is_active ? 'bo-pill--ok' : 'bo-pill--off' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="bo-pill bo-pill--order">#{{ $product->sort_order }}</span>
                    </div>
                    <div class="bo-item-card__body">
                        <span class="bo-item-card__kicker">{{ $product->category_label }}</span>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->description }}</p>
                        <div class="bo-item-card__price">
                            {{ $product->price ? 'Rp '.number_format($product->price, 0, ',', '.') : 'Harga menyesuaikan' }}
                        </div>
                    </div>
                    <div class="bo-item-card__foot">
                        <a class="btn btn--outline btn--sm" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Hapus produk '{{ $product->name }}'?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
