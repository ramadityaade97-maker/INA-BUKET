<a href="{{ route('home') }}#beranda" class="brand {{ $class ?? '' }}" aria-label="{{ $brand['name'] ?? 'INA BUKET' }}, kembali ke beranda">
    <span class="brand__mark" aria-hidden="true">
        @if (! empty($brand['logo_url']))
            <img class="brand__logo-img" src="{{ $brand['logo_url'] }}" alt="">
        @else
            <svg viewBox="0 0 48 48" fill="none" focusable="false">
                <circle cx="24" cy="24" r="22.5" stroke="currentColor" stroke-opacity=".32"/>
                <g stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M24 21.5c-1.9-3.9-1.2-7.6.9-9.1 2.2 1.5 2.9 5.2.9 9.1Z"/>
                    <path d="M26.2 23c4.1-1.4 7.6-.2 8.7 2.1-1.8 2-5.6 2.2-9.1-.2Z"/>
                    <path d="M26.4 26c3.1 3 3.4 6.7 1.6 8.8-2.5-1-4.1-4.4-2.8-8.4Z"/>
                    <path d="M21.6 26c-3.1 3-3.4 6.7-1.6 8.8 2.5-1 4.1-4.4 2.8-8.4Z"/>
                    <path d="M21.8 23c-4.1-1.4-7.6-.2-8.7 2.1 1.8 2 5.6 2.2 9.1-.2Z"/>
                    <path d="M24 21.5v13"/>
                    <path d="M24 31c-3.8-.1-6-1.8-6.7-4.4 3.6-1 6 .4 6.7 4.4Z"/>
                    <path d="M24 34.5c3.8-.1 6-1.8 6.7-4.4-3.6-1-6 .4-6.7 4.4Z"/>
                </g>
            </svg>
        @endif
    </span>
    <span class="brand__text">
        <span class="brand__name">{{ $brand['name'] ?? 'INA BUKET' }}</span>
        @if (! empty($brand['subtitle']))
            <span class="brand__sub">{{ $brand['subtitle'] }}</span>
        @endif
    </span>
</a>
