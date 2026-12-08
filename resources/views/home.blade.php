@extends('layouts.app')

@section('title', 'INA BUKET | Beautiful Bouquets, Made with Love.')
@section('meta_description', 'Ina Buket membuat flower bouquet, money bouquet, snack bouquet, graduation bouquet, custom bouquet, dan gift bouquet di Sesetan, Denpasar Selatan, Bali. Dirangkai dengan penuh perhatian.')

@section('content')
    @include('partials.sections.hero')
    @include('partials.sections.about')
    @include('partials.sections.products')
    @include('partials.sections.why')
    @include('partials.sections.gallery')
    @include('partials.sections.order')
    @include('partials.sections.testimonials')
    @include('partials.sections.contact')
@endsection

@push('dialogs')
    @include('partials.product-modal')
    @include('partials.lightbox')
@endpush
