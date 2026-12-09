@extends('layouts.admin')

@section('title', $order->order_code.' | Admin INA BUKET')
@section('page_title', 'Detail Pesanan '.$order->order_code)

@section('content')
    <a class="admin-back" href="{{ route('admin.orders.index') }}">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
        Kembali ke daftar pesanan
    </a>

    <header class="admin-detail-head">
        <div>
            <p class="eyebrow">Detail pesanan</p>
            <h1>{{ $order->order_code }}</h1>
            <p>
                Masuk {{ $order->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WITA
                @if ($order->updated_at->gt($order->created_at))
                    Diperbarui {{ $order->updated_at->locale('id')->translatedFormat('d M Y, H:i') }}
                @endif
            </p>
        </div>
        <span class="status-badge status-badge--{{ $order->status }}">{{ $order->status_label }}</span>
    </header>

    <div class="admin-detail-grid">
        <div class="admin-detail-main">
            <section class="admin-card">
                <h2>Data pelanggan</h2>

                <dl class="admin-detail-list">
                    <div>
                        <dt>Nama</dt>
                        <dd>{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt>WhatsApp</dt>
                        <dd>
                            <a href="{{ $order->whatsapp_url }}" target="_blank" rel="noopener">{{ $order->whatsapp_display }}</a>
                        </dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $order->email ?: 'Belum diisi' }}</dd>
                    </div>
                </dl>

                <a class="btn btn--outline btn--sm" href="{{ $order->whatsapp_url }}" target="_blank" rel="noopener">
                    Chat pelanggan
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </section>

            <section class="admin-card">
                <h2>Detail pesanan</h2>

                <dl class="admin-detail-list">
                    <div>
                        <dt>Produk</dt>
                        <dd>{{ $order->product_name }}</dd>
                    </div>
                    <div>
                        <dt>Jumlah</dt>
                        <dd>{{ $order->quantity }} buket</dd>
                    </div>
                    <div>
                        <dt>Tanggal acara</dt>
                        <dd>{{ $order->event_date?->locale('id')->translatedFormat('d F Y') ?? 'Belum ditentukan' }}</dd>
                    </div>
                    <div>
                        <dt>Anggaran</dt>
                        <dd>{{ $order->budget ?: 'Belum ditentukan' }}</dd>
                    </div>
                    <div>
                        <dt>Pengambilan</dt>
                        <dd>{{ $order->delivery_label }}</dd>
                    </div>
                    @if ($order->address)
                        <div class="admin-detail-list__full">
                            <dt>Alamat pengiriman</dt>
                            <dd>{{ $order->address }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="admin-card">
                <h2>Detail desain</h2>
                <p class="admin-notes">{{ $order->design_notes }}</p>
            </section>
        </div>

        <aside class="admin-detail-side">
            <section class="admin-card">
                <h2>Ubah status</h2>
                <p class="admin-card__hint">Status membantu memantau progres pesanan.</p>

                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="admin-status-form">
                    @csrf
                    @method('PATCH')

                    <label class="visually-hidden" for="status">Status pesanan</label>
                    <select id="status" name="status">
                        @foreach (\App\Models\Order::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button class="btn btn--primary btn--sm btn--block" type="submit">Simpan status</button>
                </form>
            </section>

            <section class="admin-card">
                <h2>Ringkasan cepat</h2>
                <dl class="admin-detail-list admin-detail-list--compact">
                    <div>
                        <dt>Kode</dt>
                        <dd>{{ $order->order_code }}</dd>
                    </div>
                    <div>
                        <dt>Produk</dt>
                        <dd>{{ $order->product_name }}</dd>
                    </div>
                    <div>
                        <dt>Jumlah</dt>
                        <dd>{{ $order->quantity }} buket</dd>
                    </div>
                </dl>
            </section>

            <section class="admin-card admin-card--danger">
                <h2>Hapus pesanan</h2>
                <p class="admin-card__hint">
                    Data akan dihapus permanen. Gunakan hanya untuk pesanan duplikat atau spam.
                </p>

                <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" data-confirm="Hapus pesanan {{ $order->order_code }}? Tindakan ini tidak bisa dibatalkan.">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn--danger btn--sm btn--block" type="submit">Hapus pesanan</button>
                </form>
            </section>
        </aside>
    </div>
@endsection
