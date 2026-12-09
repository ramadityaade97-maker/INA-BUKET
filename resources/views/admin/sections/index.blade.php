@extends('layouts.admin')

@section('title', 'Custom Section Builder | INA BUKET')
@section('page_title', 'Custom Section')

@section('content')
    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Section Builder</p>
            <h1>Tambah <em>Custom Section</em></h1>
            <p>Buat section baru sesuai kebutuhan (misal: Paket Hampers Lebaran/Wisuda, Info Pengiriman, Promo Bundling, atau Pengumuman Khusus) dan pilih posisinya di beranda.</p>
        </div>
        <a class="btn btn--primary btn--sm" href="{{ route('admin.sections.create') }}">+ Buat Section Baru</a>
    </header>

    @if ($sections->isEmpty())
        <div class="admin-empty">
            <h2>Belum ada custom section</h2>
            <p>Kamu bisa menambahkan blok konten, promo, atau fitur informasi baru kapan saja tanpa mengubah kode.</p>
            <a class="btn btn--primary btn--sm" href="{{ route('admin.sections.create') }}">+ Buat Section Pertama</a>
        </div>
    @else
        <div class="bo-stack">
            @foreach ($sections as $section)
                <article class="bo-panel bo-section-row {{ $section->is_active ? '' : 'is-muted' }}">
                    <div class="bo-section-row__info">
                        <div class="bo-section-row__badges">
                            <span class="bo-pill {{ $section->is_active ? 'bo-pill--ok' : 'bo-pill--off' }}">
                                {{ $section->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <span class="bo-pill">{{ $positions[$section->position] ?? $section->position }}</span>
                            <span class="bo-pill">{{ $layouts[$section->layout] ?? $section->layout }}</span>
                            <span class="bo-pill">Tema: {{ ucfirst($section->theme) }}</span>
                        </div>
                        <h3>
                            {{ $section->title }}
                            @if ($section->accent)
                                <em>{{ $section->accent }}</em>
                            @endif
                        </h3>
                        @if ($section->body)
                            <p>{{ \Illuminate\Support\Str::limit($section->body, 180) }}</p>
                        @endif
                    </div>

                    <div class="bo-section-row__actions">
                        <a class="btn btn--outline btn--sm" href="{{ route('admin.sections.edit', $section) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.sections.destroy', $section) }}" data-confirm="Hapus custom section '{{ $section->title }}'?">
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
