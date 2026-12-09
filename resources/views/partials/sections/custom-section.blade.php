@php
    $theme = in_array($section['theme'] ?? 'cream', ['cream', 'blush', 'forest'], true) ? $section['theme'] : 'cream';
    $layout = in_array($section['layout'] ?? 'split', ['split', 'center', 'banner'], true) ? $section['layout'] : 'split';
    $paragraphs = collect(preg_split('/\r\n|\r|\n/', (string) ($section['body'] ?? '')))
        ->map(fn (string $line) => trim($line))
        ->filter()
        ->values();
    $btnClass = $theme === 'forest' ? 'btn btn--light' : 'btn btn--primary';
@endphp

<section class="section custom-sec custom-sec--{{ $theme }}" id="section-{{ $section['id'] }}">
    <div class="container">
        @if ($layout === 'banner')
            <div class="custom-sec__banner" data-reveal>
                <div style="max-width: 38rem;">
                    @if (! empty($section['eyebrow']))
                        <p class="eyebrow">{{ $section['eyebrow'] }}</p>
                    @endif
                    <h2 class="custom-sec__title">
                        {{ $section['title'] }}
                        @if (! empty($section['accent']))
                            <em>{{ $section['accent'] }}</em>
                        @endif
                    </h2>
                    @if ($paragraphs->isNotEmpty())
                        <div class="custom-sec__body">
                            @foreach ($paragraphs as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if (! empty($section['cta_label']) && ! empty($section['cta_url']))
                    <div>
                        <a class="{{ $btnClass }}" href="{{ $section['cta_url'] }}">
                            {{ $section['cta_label'] }}
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>
                @endif
            </div>
        @elseif ($layout === 'center')
            <div class="custom-sec__center" data-reveal>
                @if (! empty($section['eyebrow']))
                    <p class="eyebrow">{{ $section['eyebrow'] }}</p>
                @endif
                <h2 class="custom-sec__title">
                    {{ $section['title'] }}
                    @if (! empty($section['accent']))
                        <em>{{ $section['accent'] }}</em>
                    @endif
                </h2>
                @if ($paragraphs->isNotEmpty())
                    <div class="custom-sec__body">
                        @foreach ($paragraphs as $p)
                            <p>{{ $p }}</p>
                        @endforeach
                    </div>
                @endif
                @if (! empty($section['cta_label']) && ! empty($section['cta_url']))
                    <div class="custom-sec__actions">
                        <a class="{{ $btnClass }}" href="{{ $section['cta_url'] }}">
                            {{ $section['cta_label'] }}
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </div>
                @endif
                @if (! empty($section['image_url']))
                    <div class="custom-sec__media">
                        <img src="{{ $section['image_url'] }}" alt="{{ $section['title'] }}" loading="lazy" decoding="async">
                    </div>
                @endif
            </div>
        @else
            <div class="custom-sec__split" data-reveal>
                <div>
                    @if (! empty($section['eyebrow']))
                        <p class="eyebrow">{{ $section['eyebrow'] }}</p>
                    @endif
                    <h2 class="custom-sec__title">
                        {{ $section['title'] }}
                        @if (! empty($section['accent']))
                            <em>{{ $section['accent'] }}</em>
                        @endif
                    </h2>
                    @if ($paragraphs->isNotEmpty())
                        <div class="custom-sec__body">
                            @foreach ($paragraphs as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (! empty($section['cta_label']) && ! empty($section['cta_url']))
                        <div class="custom-sec__actions">
                            <a class="{{ $btnClass }}" href="{{ $section['cta_url'] }}">
                                {{ $section['cta_label'] }}
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                        </div>
                    @endif
                </div>

                @if (! empty($section['image_url']))
                    <div class="custom-sec__media">
                        <img src="{{ $section['image_url'] }}" alt="{{ $section['title'] }}" loading="lazy" decoding="async">
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
