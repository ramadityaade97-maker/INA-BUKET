@extends('layouts.admin')

@section('title', 'Pesanan Masuk | Admin INA BUKET')
@section('page_title', 'Pesanan Masuk')

@section('content')
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Panel Admin</p>
            <h1>Pesanan Masuk</h1>
            <p>Kelola pesanan yang dikirim melalui form website.</p>
        </div>
        <a class="btn btn--primary btn--sm" href="{{ route('order.create') }}" target="_blank" rel="noopener">
            Buka form pesanan
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 17 17 7M8 7h9v9"/></svg>
        </a>
    </header>

    <div class="admin-stats">
        <a class="admin-stat" href="{{ route('admin.orders.index') }}">
            <span>Total</span>
            <strong>{{ $totalOrders }}</strong>
        </a>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <a class="admin-stat admin-stat--{{ $key }} {{ $status === $key ? 'is-active' : '' }}" href="{{ route('admin.orders.index', ['status' => $key]) }}">
                <span>{{ $label }}</span>
                <strong>{{ $counts->get($key, 0) }}</strong>
            </a>
        @endforeach
    </div>

    <form class="admin-filters" method="GET" action="{{ route('admin.orders.index') }}">
        <div class="admin-filters__field">
            <label for="q">Cari pesanan</label>
            <input type="search" id="q" name="q" value="{{ $search }}" placeholder="Kode, nama, WhatsApp, produk...">
        </div>

        <div class="admin-filters__field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn--primary btn--sm" type="submit">Terapkan</button>
        @if ($search !== '' || $status !== '')
            <a class="admin-filters__reset" href="{{ route('admin.orders.index') }}">Reset</a>
        @endif
    </form>

    @if ($orders->isEmpty())
        <div class="admin-empty">
            <span aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M4 9h16l-1.5 10.5h-13L4 9Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/><path d="M8.5 9V7a3.5 3.5 0 0 1 7 0v2" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
            </span>
            <h2>Belum ada pesanan</h2>
            <p>Pesanan baru akan muncul di sini setelah pelanggan mengirim form.</p>
        </div>
    @else
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Pelanggan</th>
                        <th scope="col">Produk</th>
                        <th scope="col">Acara</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td data-label="Kode">
                                <a class="admin-code" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a>
                                <small>{{ $order->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</small>
                            </td>
                            <td data-label="Pelanggan">
                                <strong>{{ $order->customer_name }}</strong>
                                <small>{{ $order->whatsapp_display }}</small>
                            </td>
                            <td data-label="Produk">
                                <strong>{{ $order->product_name }}</strong>
                                <small>{{ $order->quantity }} buket</small>
                            </td>
                            <td data-label="Acara">
                                @if ($order->event_date)
                                    <strong>{{ $order->event_date->locale('id')->translatedFormat('d M Y') }}</strong>
                                @else
                                    <span class="admin-muted">Belum ditentukan</span>
                                @endif
                                <small>{{ $order->delivery_label }}</small>
                            </td>
                            <td data-label="Status">
                                <span class="status-badge status-badge--{{ $order->status }}">{{ $order->status_label }}</span>
                            </td>
                            <td>
                                <a class="admin-row-link" href="{{ route('admin.orders.show', $order) }}" aria-label="Lihat pesanan {{ $order->order_code }}">
                                    Lihat
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="admin-pagination">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
