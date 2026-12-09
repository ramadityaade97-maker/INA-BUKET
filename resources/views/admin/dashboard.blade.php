@extends('layouts.admin')

@section('title', 'Dashboard Back Office | INA BUKET')
@section('page_title', 'Dashboard')

@section('content')
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Ringkasan Back Office</p>
            <h1>Kelola <em>INA BUKET</em> Tanpa Coding</h1>
            <p>Ubah tampilan website, kelola katalog buket, aktifkan fitur promo/FAQ, tambah section baru, dan pantau pesanan dari satu tempat.</p>
        </div>
        <div class="bo-head-actions">
            <a class="btn btn--outline btn--sm" href="{{ route('admin.sections.create') }}">+ Custom Section</a>
            <a class="btn btn--primary btn--sm" href="{{ route('admin.products.create') }}">+ Tambah Buket</a>
        </div>
    </header>

    <section class="bo-kpi-grid" aria-label="Statistik website">
        <a class="bo-kpi" href="{{ route('admin.orders.index') }}">
            <span>Pesanan Baru</span>
            <strong>{{ $stats['new_orders'] }}</strong>
            <small>dari {{ $stats['total_orders'] }} total pesanan</small>
        </a>
        <a class="bo-kpi" href="{{ route('admin.products.index') }}">
            <span>Produk Buket Aktif</span>
            <strong>{{ $stats['products'] }}</strong>
            <small>Tampil di katalog &amp; form pesan</small>
        </a>
        <a class="bo-kpi" href="{{ route('admin.gallery.index') }}">
            <span>Foto Galeri</span>
            <strong>{{ $stats['gallery'] }}</strong>
            <small>Aktif di beranda</small>
        </a>
        <a class="bo-kpi" href="{{ route('admin.features.index') }}">
            <span>Fitur &amp; Section Aktif</span>
            <strong>{{ $stats['active_features'] }}/{{ $stats['total_features'] }}</strong>
            <small>{{ $stats['faqs'] }} FAQ &bull; {{ $stats['custom_sections'] }} custom section</small>
        </a>
    </section>

    <section class="bo-quick-grid" aria-label="Menu cepat kustomisasi">
        <a class="bo-quick-card" href="{{ route('admin.settings.edit') }}">
            <span class="bo-quick-card__tag">Tampilan &amp; Identitas</span>
            <h2>Ubah Teks, Foto &amp; Warna Tema</h2>
            <p>Sesuaikan nama brand, nomor WhatsApp, teks Hero &amp; Tentang Kami, logo, serta palet warna website secara langsung.</p>
        </a>

        <a class="bo-quick-card" href="{{ route('admin.features.index') }}">
            <span class="bo-quick-card__tag">Fitur Modular</span>
            <h2>Nyalakan / Matikan Section &amp; Promo</h2>
            <p>Aktifkan banner promo atas, kelola FAQ interaktif, atau sembunyikan section tertentu hanya dengan satu klik.</p>
        </a>

        <a class="bo-quick-card" href="{{ route('admin.sections.index') }}">
            <span class="bo-quick-card__tag">Section Builder</span>
            <h2>Tambahkan Section &amp; Konten Baru</h2>
            <p>Buat blok promo spesial, informasi pengiriman, atau paket hampers baru lengkap dengan foto, tema warna, dan tombol CTA.</p>
        </a>

        <a class="bo-quick-card" href="{{ route('admin.order-form.edit') }}">
            <span class="bo-quick-card__tag">Halaman Pesan</span>
            <h2>Atur Opsi Anggaran &amp; Inspirasi</h2>
            <p>Kustomisasi judul halaman Pesan Sekarang, daftar pilihan anggaran, dan chip inspirasi desain cepat.</p>
        </a>
    </section>

    <section class="bo-panel">
        <div class="bo-panel__head">
            <div>
                <h2>Pesanan Terbaru</h2>
                <p>6 pesanan terakhir yang masuk melalui formulir website.</p>
            </div>
            <a class="text-link" href="{{ route('admin.orders.index') }}">Lihat semua pesanan &rarr;</a>
        </div>

        @if ($recentOrders->isEmpty())
            <p class="bo-empty-inline">Belum ada pesanan masuk. Pesanan dari halaman <strong>/pesan</strong> akan otomatis tampil di sini.</p>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pemesan</th>
                            <th>Produk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td data-label="Kode">
                                    <a class="admin-code" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a>
                                    <small>{{ $order->created_at->format('d M Y, H:i') }}</small>
                                </td>
                                <td data-label="Pemesan">
                                    <strong>{{ $order->customer_name }}</strong>
                                    <small>{{ $order->whatsapp_display }}</small>
                                </td>
                                <td data-label="Produk">
                                    <strong>{{ $order->product_name }}</strong>
                                    <small>{{ $order->quantity }} buket &bull; {{ $order->delivery_label }}</small>
                                </td>
                                <td data-label="Status">
                                    <span class="status-badge status-badge--{{ $order->status }}">{{ $order->status_label }}</span>
                                </td>
                                <td data-label="Aksi">
                                    <a class="admin-row-link" href="{{ route('admin.orders.show', $order) }}">Detail &rarr;</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
