@extends('layouts.app')

@section('title', 'Pesanan Diterima | INA BUKET')
@section('meta_description', 'Pesanan Ina Buket berhasil disimpan. Lanjutkan konfirmasi melalui WhatsApp admin.')
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="order-success" id="pesanan-diterima">
        <div class="container">
            <div class="order-success__inner" data-reveal>
                <span class="order-success__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" focusable="false">
                        <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>

                <p class="eyebrow">Pesanan diterima</p>
                <h1>Terima kasih, <em>{{ $order['name'] }}</em>.</h1>
                <p class="order-success__lead">
                    Pesananmu sudah tersimpan dengan kode <strong>{{ $order['code'] }}</strong>.
                    Satu langkah lagi: lanjutkan ke WhatsApp agar admin dapat mengonfirmasi detail dan
                    harga final.
                </p>

                <div class="order-success__card">
                    <div class="order-success__card-head">
                        <div>
                            <span>Kode pesanan</span>
                            <strong>{{ $order['code'] }}</strong>
                        </div>
                        <span class="status-badge status-badge--baru">Menunggu konfirmasi</span>
                    </div>

                    <dl class="order-success__details">
                        <div>
                            <dt>Produk</dt>
                            <dd>{{ $order['product'] }} {{ $order['quantity'] }} buket</dd>
                        </div>
                        <div>
                            <dt>Tanggal acara</dt>
                            <dd>{{ $order['event_date'] ?? 'Belum ditentukan' }}</dd>
                        </div>
                        <div>
                            <dt>Anggaran</dt>
                            <dd>{{ $order['budget'] }}</dd>
                        </div>
                        <div>
                            <dt>Pengambilan</dt>
                            <dd>{{ $order['delivery'] }}</dd>
                        </div>
                        @if ($order['address'])
                            <div class="order-success__detail-full">
                                <dt>Alamat</dt>
                                <dd>{{ $order['address'] }}</dd>
                            </div>
                        @endif
                        <div class="order-success__detail-full">
                            <dt>Detail desain</dt>
                            <dd>{{ $order['notes'] }}</dd>
                        </div>
                    </dl>

                    <a class="btn btn--primary btn--block" href="{{ $order['whatsapp_url'] }}" target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="btn-whatsapp-icon">
                            <path d="M19.05 4.91A9.82 9.82 0 0 0 12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.91-7.02ZM12.05 20.03h-.01a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.36c0-4.54 3.7-8.23 8.24-8.23 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.82c0 4.54-3.69 8.21-8.23 8.21Zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07s.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28Z"/>
                        </svg>
                        Lanjutkan ke WhatsApp
                    </a>

                    @if (! empty($order['email']) && ! empty($order['email_sent']))
                        <p class="order-success__note" style="margin-bottom: 10px;">
                            Salinan nota pesanan juga telah dikirim ke <strong>{{ $order['email'] }}</strong>.
                            Jika belum terlihat, cek folder spam/promosi.
                        </p>
                    @elseif (! empty($order['email']))
                        <p class="order-success__note" style="margin-bottom: 10px;">
                            Email nota ke <strong>{{ $order['email'] }}</strong> belum berhasil dikirim otomatis.
                            Silakan simpan kode pesanan ini dan lanjutkan konfirmasi via WhatsApp.
                        </p>
                    @endif

                    <p class="order-success__note">
                        Tombol di atas membuka WhatsApp dengan ringkasan pesananmu. Jika WhatsApp tidak
                        terbuka, hubungi admin melalui Instagram {{ $brand['instagram'] }} dan sebutkan
                        kode pesanan.
                    </p>
                </div>

                <div class="order-success__actions">
                    <a class="btn btn--outline" href="{{ route('order.create') }}">Buat pesanan lain</a>
                    <a class="text-link" href="{{ route('home') }}">
                        Kembali ke beranda
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
