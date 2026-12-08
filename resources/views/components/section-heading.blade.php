@props([
    'eyebrow' => null,
    'title' => '',
    'accent' => null,
    'description' => null,
    'align' => 'left',
    'light' => false,
])

<header {{ $attributes->class([
    'section-heading',
    'section-heading--center' => $align === 'center',
    'section-heading--light' => $light,
]) }} data-reveal>
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif

    <h2 class="section-heading__title">
        {{ $title }}
        @if ($accent)
            <em>{{ $accent }}</em>
        @endif
    </h2>

    @if ($description)
        <p class="section-heading__description">{{ $description }}</p>
    @endif
</header>
