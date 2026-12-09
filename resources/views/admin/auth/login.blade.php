<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>Login Back Office | {{ $brand['name'] ?? 'INA BUKET' }}</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,500;1,600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bo-login-body">
    <main class="bo-login-wrap">
        <div class="bo-login-card">
            <div class="bo-login-card__head">
                <span class="bo-login-mark" aria-hidden="true">
                    <svg viewBox="0 0 48 48" fill="none" focusable="false">
                        <g stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M24 21.5c-1.9-3.9-1.2-7.6.9-9.1 2.2 1.5 2.9 5.2.9 9.1Z"/>
                            <path d="M26.2 23c4.1-1.4 7.6-.2 8.7 2.1-1.8 2-5.6 2.2-9.1-.2Z"/>
                            <path d="M26.4 26c3.1 3 3.4 6.7 1.6 8.8-2.5-1-4.1-4.4-2.8-8.4Z"/>
                            <path d="M21.6 26c-3.1 3-3.4 6.7-1.6 8.8 2.5-1 4.1-4.4 2.8-8.4Z"/>
                            <path d="M21.8 23c-4.1-1.4-7.6-.2-8.7 2.1 1.8 2 5.6 2.2 9.1-.2Z"/>
                            <path d="M24 21.5v13"/>
                        </g>
                    </svg>
                </span>
                <p class="eyebrow">Back Office CMS</p>
                <h1>Masuk ke <em>{{ $brand['name'] ?? 'INA BUKET' }}</em></h1>
                <p class="bo-login-sub">Kelola konten, tema, produk buket, fitur, dan pesanan tanpa mengubah kode.</p>
            </div>

            @if (session('admin_success'))
                <div class="admin-flash" role="status">{{ session('admin_success') }}</div>
            @endif

            @if (session('admin_error'))
                <div class="admin-flash admin-flash--error" role="alert">{{ session('admin_error') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="bo-form">
                @csrf

                <div class="form-field">
                    <label for="username">Email atau username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        placeholder="Email atau username Back Office"
                        required
                        autofocus
                    >
                    @error('username')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Masukkan password Back Office"
                        required
                    >
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn--primary btn--block">
                    Masuk ke Back Office
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            @if ($usingDefaultCredentials)
                <p class="bo-login-hint">
                    Login awal bawaan: username <strong>admin</strong> &amp; password <strong>inabuket123</strong>.
                    Segera ganti di menu <em>Website &amp; Tema &rarr; Akun Login</em> setelah masuk.
                </p>
            @endif

            <div class="bo-login-foot">
                <a class="text-link" href="{{ route('home') }}">
                    &larr; Kembali ke website utama
                </a>
            </div>
        </div>
    </main>
</body>
</html>
