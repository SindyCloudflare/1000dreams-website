@extends('hotel.layouts.app')

@section('theme_color', '#102f27')
@section('meta_description', $room->description ?: 'Explore the facilities in '.$room->name.' at 1000 Dream Bungalow in Lovina, North Bali.')
@section('title', $room->name.' | 1000 Dream Bungalow')

@push('structured_data')
@php
    $roomSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'HotelRoom',
        'name' => $room->name,
        'description' => $room->description,
        'image' => $room->resolvedImageUrl(),
        'url' => route('hotel.room', $room),
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($roomSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@push('styles')
<link href="{{ asset('assets/hotel/subpages.css') }}?v={{ filemtime(public_path('assets/hotel/subpages.css')) }}" rel="stylesheet"/>
@endpush

@section('content')
<header class="site-header subpage-header">
    <a class="brand" href="{{ route('hotel.home') }}">
        <span class="brand-mark">1000</span>
        <span class="brand-copy"><b>DREAM BUNGALOW</b><small>LOVINA · BALI</small></span>
    </a>
    <nav class="main-nav">
        <a href="{{ route('hotel.home') }}">Home</a>
        <a class="active" href="{{ route('hotel.rooms') }}">Rooms</a>
        <a href="{{ route('hotel.home') }}#story">Our Story</a>
        <a href="{{ route('hotel.home') }}#location">Location</a>
    </nav>
    <a class="header-cta" href="{{ route('hotel.home') }}#contact">Contact us <span>↗</span></a>
</header>

<section class="room-hero">
    <img alt="{{ $room->image_alt ?: $room->name }}" class="room-hero-bg" data-zoomable src="{{ $room->resolvedImageUrl() }}"/>
    <div class="room-hero-shade" aria-hidden="true"></div>
    <div class="room-hero-content">
        @if (filled($room->collection_label))
            <p class="eyebrow light">{{ $room->collection_label }}</p>
        @endif
        <h1>{{ $room->name }}</h1>
        @if (filled($room->description))
            <p class="room-hero-description">{{ $room->description }}</p>
        @endif
    </div>
</section>

<main class="room-facilities-main" id="facilities">
    @if ($facilities->isNotEmpty())
        <div class="room-facility-grid">
            @foreach ($facilities as $facility)
                <article class="room-facility-item">
                    <div class="room-facility-photo">
                        <img alt="{{ $facility->image_alt ?: $facility->title }}" data-zoomable src="{{ $facility->resolvedImageUrl() }}"/>
                    </div>
                    <div class="room-facility-copy">
                        <h2>{{ $facility->title }}</h2>
                        @if (filled($facility->description))
                            <p>{{ $facility->description }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="room-facility-empty">
            <p>Room facility details will be shared here soon.</p>
        </div>
    @endif

    <div class="room-facility-actions">
        <a class="text-link dark-link" href="{{ route('hotel.rooms') }}">← Back to all rooms</a>
        <a class="button button-outline" href="{{ $contact?->whatsappUrl() ?? 'https://wa.me/6281339748844' }}" rel="noopener" target="_blank">Enquire about {{ $room->name }} <span>↗</span></a>
    </div>
</main>

<footer class="site-footer">
    <a class="brand footer-brand" href="{{ route('hotel.home') }}">
        <span class="brand-mark">1000</span>
        <span class="brand-copy"><b>DREAM BUNGALOW</b><small>LOVINA · BALI</small></span>
    </a>
    <p>© 1000 Dream Bungalow. A little paradise in North Bali. · <a href="{{ request()->getScheme().'://'.config('domain.restaurant') }}" target="_blank" rel="noopener">1000 Dream Restaurant</a></p>
    <a href="{{ route('hotel.rooms') }}">Back to rooms ↑</a>
</footer>
@endsection
