@extends('layouts.admin')

@section('title', 'Pengaturan Website & Tema | INA BUKET')
@section('page_title', 'Website & Tema')

@section('content')
    @php
        $activeTab = request('tab', 'brand');
    @endphp

    <header class="admin-page-head">
        <div>
            <p class="eyebrow">Kustomisasi Tanpa Coding</p>
            <h1>Pengaturan <em>Website &amp; Tema</em></h1>
            <p>Setiap perubahan yang kamu simpan akan langsung diterapkan pada tampilan publik website.</p>
        </div>
    </header>

    <nav class="bo-tabs" aria-label="Tab pengaturan">
        <a class="bo-tab {{ $activeTab === 'brand' ? 'is-active' : '' }}" href="{{ route('admin.settings.edit', ['tab' => 'brand']) }}">Brand &amp; Kontak</a>
        <a class="bo-tab {{ $activeTab === 'content' ? 'is-active' : '' }}" href="{{ route('admin.settings.edit', ['tab' => 'content']) }}">Hero &amp; Tentang Kami</a>
        <a class="bo-tab {{ $activeTab === 'theme' ? 'is-active' : '' }}" href="{{ route('admin.settings.edit', ['tab' => 'theme']) }}">Palet Warna Tema</a>
        <a class="bo-tab {{ $activeTab === 'account' ? 'is-active' : '' }}" href="{{ route('admin.settings.edit', ['tab' => 'account']) }}">Akun Login</a>
    </nav>

    @if ($activeTab === 'brand')
        <form method="POST" action="{{ route('admin.settings.brand') }}" enctype="multipart/form-data" class="bo-panel bo-form">
            @csrf
            @method('PUT')

            <div class="bo-panel__head">
                <div>
                    <h2>Identitas Brand &amp; Kontak</h2>
                    <p>Mengatur nama toko, logo, nomor WhatsApp tujuan pesanan, Instagram, dan alamat.</p>
                </div>
            </div>

            <div class="bo-form-grid">
                <div class="form-field">
                    <label for="brand_name">Nama Brand *</label>
                    <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $settings['brand_name']) }}" required>
                </div>
                <div class="form-field">
                    <label for="brand_subtitle">Subtitle Brand</label>
                    <input type="text" id="brand_subtitle" name="brand_subtitle" value="{{ old('brand_subtitle', $settings['brand_subtitle']) }}">
                </div>
                <div class="form-field form-field--full">
                    <label for="brand_tagline">Tagline</label>
                    <input type="text" id="brand_tagline" name="brand_tagline" value="{{ old('brand_tagline', $settings['brand_tagline']) }}">
                </div>
                <div class="form-field form-field--full">
                    <label for="brand_description">Deskripsi Singkat Brand *</label>
                    <textarea id="brand_description" name="brand_description" rows="3" required>{{ old('brand_description', $settings['brand_description']) }}</textarea>
                </div>

                <div class="form-field">
                    <label for="whatsapp">Nomor WhatsApp Admin *</label>
                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp']) }}" placeholder="6281234567890" required>
                    <p class="form-hint">Format 628... atau 08... (otomatis dikonversi ke format WhatsApp).</p>
                </div>
                <div class="form-field">
                    <label for="instagram">Username Instagram</label>
                    <input type="text" id="instagram" name="instagram" value="{{ old('instagram', $settings['instagram']) }}" placeholder="@inabuketbali">
                </div>
                <div class="form-field">
                    <label for="instagram_url">Link Profil Instagram</label>
                    <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}">
                </div>
                <div class="form-field">
                    <label for="location">Lokasi / Alamat Singkat *</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $settings['location']) }}" required>
                </div>
                <div class="form-field form-field--full">
                    <label for="maps_url">Link Google Maps</label>
                    <input type="url" id="maps_url" name="maps_url" value="{{ old('maps_url', $settings['maps_url']) }}">
                </div>
                <div class="form-field form-field--full">
                    <label for="whatsapp_message">Pesan Default Tombol Chat WhatsApp *</label>
                    <input type="text" id="whatsapp_message" name="whatsapp_message" value="{{ old('whatsapp_message', $settings['whatsapp_message']) }}" required>
                </div>

                <div class="form-field form-field--full">
                    <label for="logo_file">Upload Logo Custom (Opsional)</label>
                    @if ($logoImageUrl)
                        <div class="bo-image-preview">
                            <img src="{{ $logoImageUrl }}" alt="Logo custom">
                            <label class="bo-check-inline">
                                <input type="checkbox" name="remove_logo" value="1">
                                Kembalikan ke logo bunga bawaan
                            </label>
                        </div>
                    @endif
                    <input type="file" id="logo_file" name="logo_file" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                    <p class="form-hint">PNG/SVG transparan disarankan (maks. 2MB).</p>
                </div>
            </div>

            <div class="bo-form-actions">
                <button type="submit" class="btn btn--primary">Simpan Identitas &amp; Kontak</button>
            </div>
        </form>
    @elseif ($activeTab === 'content')
        <form method="POST" action="{{ route('admin.settings.content') }}" enctype="multipart/form-data" class="bo-panel bo-form">
            @csrf
            @method('PUT')

            <div class="bo-panel__head">
                <div>
                    <h2>Konten Hero (Halaman Depan)</h2>
                    <p>Ubah judul besar, kalimat pembuka, catatan melayang, dan foto utama Hero.</p>
                </div>
            </div>

            <div class="bo-form-grid">
                <div class="form-field">
                    <label for="hero_eyebrow">Label Kecil (Eyebrow)</label>
                    <input type="text" id="hero_eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $settings['hero_eyebrow']) }}">
                </div>
                <div class="form-field">
                    <label for="hero_title">Judul Baris 1 *</label>
                    <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" required>
                </div>
                <div class="form-field">
                    <label for="hero_title_accent">Kata Aksen (Italic Rose)</label>
                    <input type="text" id="hero_title_accent" name="hero_title_accent" value="{{ old('hero_title_accent', $settings['hero_title_accent']) }}">
                </div>
                <div class="form-field">
                    <label for="hero_title_line2">Judul Baris 2</label>
                    <input type="text" id="hero_title_line2" name="hero_title_line2" value="{{ old('hero_title_line2', $settings['hero_title_line2']) }}">
                </div>
                <div class="form-field form-field--full">
                    <label for="hero_description">Deskripsi Hero *</label>
                    <textarea id="hero_description" name="hero_description" rows="2" required>{{ old('hero_description', $settings['hero_description']) }}</textarea>
                </div>
                <div class="form-field">
                    <label for="hero_note">Catatan Kecil di Kartu Foto</label>
                    <input type="text" id="hero_note" name="hero_note" value="{{ old('hero_note', $settings['hero_note']) }}">
                </div>
                <div class="form-field">
                    <label for="hero_image_file">Ganti Foto Utama Hero</label>
                    <div class="bo-image-preview">
                        <img src="{{ $heroImageUrl }}" alt="Foto hero saat ini">
                        <input type="file" id="hero_image_file" name="hero_image_file" accept="image/png,image/jpeg,image/webp">
                    </div>
                </div>
            </div>

            <hr class="bo-divider">

            <div class="bo-panel__head">
                <div>
                    <h2>Konten Tentang Kami</h2>
                    <p>Ubah cerita atelier dan dua foto di section Tentang Kami.</p>
                </div>
            </div>

            <div class="bo-form-grid">
                <div class="form-field">
                    <label for="about_eyebrow">Label Kecil</label>
                    <input type="text" id="about_eyebrow" name="about_eyebrow" value="{{ old('about_eyebrow', $settings['about_eyebrow']) }}">
                </div>
                <div class="form-field">
                    <label for="about_title">Judul Utama *</label>
                    <input type="text" id="about_title" name="about_title" value="{{ old('about_title', $settings['about_title']) }}" required>
                </div>
                <div class="form-field">
                    <label for="about_title_accent">Kata Aksen (Italic)</label>
                    <input type="text" id="about_title_accent" name="about_title_accent" value="{{ old('about_title_accent', $settings['about_title_accent']) }}">
                </div>
                <div class="form-field form-field--full">
                    <label for="about_description">Ringkasan Utama *</label>
                    <textarea id="about_description" name="about_description" rows="2" required>{{ old('about_description', $settings['about_description']) }}</textarea>
                </div>
                <div class="form-field form-field--full">
                    <label for="about_body_1">Paragraf 1</label>
                    <textarea id="about_body_1" name="about_body_1" rows="3">{{ old('about_body_1', $settings['about_body_1']) }}</textarea>
                </div>
                <div class="form-field form-field--full">
                    <label for="about_body_2">Paragraf 2</label>
                    <textarea id="about_body_2" name="about_body_2" rows="3">{{ old('about_body_2', $settings['about_body_2']) }}</textarea>
                </div>
                <div class="form-field">
                    <label for="about_image_main_file">Foto Utama Tentang Kami</label>
                    <div class="bo-image-preview">
                        <img src="{{ $aboutMainImageUrl }}" alt="Foto utama tentang kami">
                        <input type="file" id="about_image_main_file" name="about_image_main_file" accept="image/png,image/jpeg,image/webp">
                    </div>
                </div>
                <div class="form-field">
                    <label for="about_image_inset_file">Foto Inset Kecil</label>
                    <div class="bo-image-preview">
                        <img src="{{ $aboutInsetImageUrl }}" alt="Foto inset tentang kami">
                        <input type="file" id="about_image_inset_file" name="about_image_inset_file" accept="image/png,image/jpeg,image/webp">
                    </div>
                </div>
            </div>

            <div class="bo-form-actions">
                <button type="submit" class="btn btn--primary">Simpan Konten Beranda</button>
            </div>
        </form>
    @elseif ($activeTab === 'theme')
        <form method="POST" action="{{ route('admin.settings.theme') }}" class="bo-panel bo-form">
            @csrf
            @method('PUT')

            <div class="bo-panel__head">
                <div>
                    <h2>Palet Warna Tema Website</h2>
                    <p>Pilih warna langsung dengan color picker untuk mengubah nuansa seluruh website secara otomatis.</p>
                </div>
            </div>

            @php
                $colorLabels = [
                    'theme_cream' => ['Latar Utama (Cream)', 'Warna latar dasar seluruh halaman'],
                    'theme_ivory' => ['Kartu & Permukaan (Ivory)', 'Warna permukaan kartu produk & form'],
                    'theme_blush' => ['Aksen Blush', 'Highlight lembut, badge, dan hover'],
                    'theme_blush_soft' => ['Latar Section Lembut', 'Latar section produk & testimoni'],
                    'theme_rose' => ['Warna Utama (Dusty Rose)', 'Tombol utama, teks aksen, dan fokus'],
                    'theme_rose_deep' => ['Warna Hover Utama', 'Warna tombol saat diarahkan kursor'],
                    'theme_forest' => ['Warna Teks & Blok Gelap', 'Heading, footer, dan section gelap'],
                    'theme_gold' => ['Aksen Emas (Gold)', 'Aksen dekoratif & detail kecil'],
                ];
            @endphp

            <div class="bo-theme-grid">
                @foreach ($colorLabels as $key => [$label, $desc])
                    <div class="bo-color-card">
                        <label for="{{ $key }}">
                            <strong>{{ $label }}</strong>
                            <small>{{ $desc }}</small>
                        </label>
                        <div class="bo-color-input">
                            <input
                                type="color"
                                id="{{ $key }}_picker"
                                value="{{ old($key, $settings[$key]) }}"
                                data-color-picker="{{ $key }}"
                            >
                            <input
                                type="text"
                                id="{{ $key }}"
                                name="{{ $key }}"
                                value="{{ old($key, $settings[$key]) }}"
                                pattern="^#[0-9a-fA-F]{6}$"
                                required
                                data-color-text="{{ $key }}"
                            >
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bo-form-actions bo-form-actions--split">
                <button type="submit" class="btn btn--primary">Terapkan Palet Warna</button>
                <button type="submit" name="reset_theme" value="1" class="btn btn--outline">Reset ke Warna Bawaan</button>
            </div>
        </form>
    @elseif ($activeTab === 'account')
        <form method="POST" action="{{ route('admin.settings.account') }}" class="bo-panel bo-form">
            @csrf
            @method('PUT')

            <div class="bo-panel__head">
                <div>
                    <h2>Akun Login Back Office</h2>
                    <p>Ganti email atau username dan password yang digunakan untuk masuk ke halaman Back Office ini.</p>
                </div>
            </div>

            <div class="bo-form-grid">
                <div class="form-field form-field--full">
                    <label for="admin_username">Email atau username login *</label>
                    <input type="text" id="admin_username" name="admin_username" value="{{ old('admin_username', $currentAdminUser) }}" autocomplete="username" required>
                </div>
                <div class="form-field">
                    <label for="admin_password">Password Baru *</label>
                    <input type="password" id="admin_password" name="admin_password" minlength="6" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="form-field">
                    <label for="admin_password_confirmation">Ulangi Password Baru *</label>
                    <input type="password" id="admin_password_confirmation" name="admin_password_confirmation" minlength="6" placeholder="Ketik ulang password" required>
                </div>
            </div>

            <div class="bo-form-actions">
                <button type="submit" class="btn btn--primary">Simpan Akun Login</button>
            </div>
        </form>
    @endif
@endsection
