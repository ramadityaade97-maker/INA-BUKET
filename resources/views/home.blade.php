@extends('layouts.app')

@section('title', ($brand['name'] ?? 'INA BUKET').' | '.($brand['tagline'] ?? 'Beautiful Bouquets, Made with Love.'))
@section('meta_description', $brand['description'] ?? 'Ina Buket membuat buket custom untuk setiap momen berharga di Bali.')

@section('content')
    @include('partials.sections.hero')

    @foreach ($customSections->get('after_hero', collect()) as $customSection)
        @include('partials.sections.custom-section', ['section' => $customSection])
    @endforeach

    @if ($siteSettings['show_about'] ?? true)
        @include('partials.sections.about')
    @endif

    @foreach ($customSections->get('after_about', collect()) as $customSection)
        @include('partials.sections.custom-section', ['section' => $customSection])
    @endforeach

    @if ($siteSettings['show_products'] ?? true)
        @include('partials.sections.products')
    @endif

    @foreach ($customSections->get('after_products', collect()) as $customSection)
        @include('partials.sections.custom-section', ['section' => $customSection])
    @endforeach

    @if ($siteSettings['show_why'] ?? true)
        @include('partials.sections.why')
    @endif

    @if ($siteSettings['show_gallery'] ?? true)
        @include('partials.sections.gallery')
    @endif

    @foreach ($customSections->get('after_gallery', collect()) as $customSection)
        @include('partials.sections.custom-section', ['section' => $customSection])
    @endforeach

    @if ($siteSettings['show_order_steps'] ?? true)
        @include('partials.sections.order')
    @endif

    @if ($siteSettings['show_testimonials'] ?? true)
        @include('partials.sections.testimonials')
    @endif

    @if (($siteSettings['show_faq'] ?? true) && $faqs->isNotEmpty())
        @include('partials.sections.faq')
    @endif

    @foreach ($customSections->get('before_contact', collect()) as $customSection)
        @include('partials.sections.custom-section', ['section' => $customSection])
    @endforeach

    @if ($siteSettings['show_contact'] ?? true)
        @include('partials.sections.contact')
    @endif
@endsection

@push('dialogs')
    @include('partials.product-modal')
    @include('partials.lightbox')
@endpush
