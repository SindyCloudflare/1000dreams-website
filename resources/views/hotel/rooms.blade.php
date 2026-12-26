@extends('hotel.layouts.app')

@section('theme_color', '#f2ebdd')
@section('meta_description', 'Explore the bungalow rooms and spaces at 1000 Dream Bungalow in Lovina, North Bali.')
@section('title', 'Our Rooms | 1000 Dream Bungalow')

@push('structured_data')
@php
    $roomsSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => '1000 Dream Bungalow Rooms',
        'url' => route('hotel.rooms'),
        'itemListElement' => $rooms->values()->map(fn ($room, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => array_filter([
                '@type' => 'HotelRoom',
                'name' => $room->name,
                'description' => $room->short_description,
                'image' => $room->image_url,
            ]),
        ])->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($roomsSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@push('styles')
<link href="{{ asset('assets/hotel/subpages.css') }}?v={{ filemtime(public_path('assets/hotel/subpages.css')) }}" rel="stylesheet"/>
@endpush

@section('content')
<header class="site-header subpage-header"><a class="brand" href="{{ route('hotel.home') }}"><span class="brand-mark">1000</span><span class="brand-copy"><b>DREAM BUNGALOW</b><small>LOVINA · BALI</small></span></a><nav class="main-nav"><a href="{{ route('hotel.home') }}">Home</a><a href="{{ route('hotel.rooms') }}">Rooms</a><a href="{{ route('hotel.home') }}#story">Our Story</a><a href="{{ route('hotel.home') }}#location">Location</a></nav><a class="header-cta" href="{{ route('hotel.home') }}#contact">Contact us <span>↗</span></a></header>
<main class="subpage-main" id="rooms"><section class="subpage-intro"><div class="subpage-intro-image"><img alt="Warm bungalow room interior" data-image="rooms_image_1" src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&amp;fit=crop&amp;w=1400&amp;q=85"/></div><div class="subpage-intro-copy"><p class="eyebrow">STAY A LITTLE LONGER</p><h1 data-text="rooms_h1_1">Find your place<br/><em>in Lovina.</em></h1><p data-text="rooms_p_1">Take a closer look at the rooms and bungalow spaces at 1000 Dream. A relaxed place to unwind, slow down and enjoy the North Bali coast.</p><a class="feature-pill" href="#room-types">Explore room types <span>↓</span></a></div></section>
<section class="room-list-section" id="room-types"><div class="subpage-section-heading"><p class="eyebrow">A PLACE TO UNWIND</p><h2 data-text="rooms_h2_1">Explore our <em>rooms.</em></h2><p data-text="rooms_p_2">Choose a space that feels right for your stay.</p></div><div class="room-grid">
@if ($rooms->isNotEmpty())
@foreach ($rooms as $index => $room)
<article class="room-card"><a href="{{ route('hotel.room', $room) }}"><img alt="{{ $room->image_alt ?: $room->name }}" data-image="rooms_image_{{ $index + 2 }}" src="{{ $room->resolvedImageUrl() }}"/></a><div class="room-card-content">@if (filled($room->collection_label))<p class="room-number">{{ $room->collection_label }}</p>@endif<h3 data-text="rooms_h3_{{ $index + 1 }}"><a href="{{ route('hotel.room', $room) }}">{{ $room->name }}</a></h3><p data-text="rooms_p_{{ $index + 3 }}">{{ $room->description }}</p><a class="room-link" href="{{ route('hotel.room', $room) }}">{{ $room->cta_label ?: 'View facilities' }} <span>↗</span></a></div></article>
@endforeach
@else
<article class="room-card"><img alt="Bungalow room with warm wooden interior" data-image="rooms_image_2" src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&amp;fit=crop&amp;w=900&amp;q=85"/><div class="room-card-content"><p class="room-number">ROOM COLLECTION · 01</p><h3 data-text="rooms_h3_1">Bungalow One</h3><p data-text="rooms_p_3">A welcoming room with a calm, natural atmosphere.</p><a class="room-link" href="{{ route('hotel.home') }}#contact">Enquire about this room <span>↗</span></a></div></article>
<article class="room-card"><img alt="Comfortable tropical guest room" data-image="rooms_image_3" src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&amp;fit=crop&amp;w=900&amp;q=85"/><div class="room-card-content"><p class="room-number">ROOM COLLECTION · 02</p><h3 data-text="rooms_h3_2">Bungalow Two</h3><p data-text="rooms_p_4">A restful space to enjoy a slower pace in Lovina.</p><a class="room-link" href="{{ route('hotel.home') }}#contact">Enquire about this room <span>↗</span></a></div></article>
<article class="room-card"><img alt="Bright and elegant accommodation interior" data-image="rooms_image_4" src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&amp;fit=crop&amp;w=900&amp;q=85"/><div class="room-card-content"><p class="room-number">ROOM COLLECTION · 03</p><h3 data-text="rooms_h3_3">Bungalow Three</h3><p data-text="rooms_p_5">A comfortable hideaway for your North Bali escape.</p><a class="room-link" href="{{ route('hotel.home') }}#contact">Enquire about this room <span>↗</span></a></div></article>
@endif
</div></section></main><footer class="site-footer"><a class="brand footer-brand" href="{{ route('hotel.home') }}"><span class="brand-mark">1000</span><span class="brand-copy"><b>DREAM BUNGALOW</b><small>LOVINA · BALI</small></span></a>
<div class="hotel-footer-awards">
  <h3 class="hotel-footer-award-title">Award</h3>
  <div class="hotel-footer-award-list">
    <div class="hotel-tripadvisor-award">
      <div id="TA_excellent583" class="TA_excellent">
        <div id="CDSWIDEXC" class="widEXC cx_brand_refresh">
          <a class="widEXCClickWrap" target="_blank"
             href="https://www.tripadvisor.com/Hotel_Review-g1600249-d2287530-Reviews-1000_Dream_Bungalow-Pemaron_Lovina_Beach_Buleleng_District_Buleleng_Regency_Bali.html"
             onclick="ta.cds.handleTALink(11863,this);return true;"></a>
          <div class="bravoBox">
            <div class="bravoWrapper"><div class="bravoText">Bravo!</div></div>
            <img src="https://www.tripadvisor.com/img/cdsi/partner/transparent_pixel-11863-2.gif" height="1" width="1" alt="">
          </div>
          <br>
          <div id="CDSWIDEXCLINK" class="widEXCLINK">
            <a target="_blank"
               href="https://www.tripadvisor.com/Hotel_Review-g1600249-d2287530-Reviews-1000_Dream_Bungalow-Pemaron_Lovina_Beach_Buleleng_District_Buleleng_Regency_Bali.html"
               rel="nofollow">1000 Dream Bungalow rated "excellent" by 194 travelers</a><br>
          </div>
          <div class="widEXCTALOGO">
            <a target="_blank" href="https://www.tripadvisor.com/" rel="noopener noreferrer">
              <img src="https://static.tacdn.com/img2/brand_refresh/Tripadvisor_lockup_horizontal_secondary_registered.svg"
                   alt="Tripadvisor" class="widEXCIMG" id="CDSWIDEXCLOGO">
            </a>
          </div>
        </div>
      </div>
      <script src="https://www.tripadvisor.com/WidgetEmbed-excellent?lang=en_US&amp;locationId=2287530&amp;display_version=2&amp;uniq=583" async></script>
      <script src="https://www.tripadvisor.com/WidgetEmbed-certificateOfExcellence?year=2020&amp;locationId=2287530&amp;display_version=2&amp;uniq=288&amp;lang=en_US" async></script>
      <script async src="https://www.jscache.com/wejs?wtype=excellent&amp;uniq=583&amp;locationId=2287530&amp;lang=en_US&amp;display_version=2" data-loadtrk="" onload="this.loadtrk=true"></script>
    </div>
    <div class="hotel-tripadvisor-award">
      <div id="TA_certificateOfExcellence288" class="TA_certificateOfExcellence">
        <div id="CDSWIDCOE" class="widCOE2020">
          <a class="widCOEClickWrap" target="_blank"
             href="https://www.tripadvisor.com/Hotel_Review-g1600249-d2287530-Reviews-1000_Dream_Bungalow-Pemaron_Lovina_Beach_Buleleng_District_Buleleng_Regency_Bali.html"
             onclick="ta.cds.handleTALink(14348,this);return true;"></a>
          <a target="_blank"
             href="https://www.tripadvisor.com/Hotel_Review-g1600249-d2287530-Reviews-1000_Dream_Bungalow-Pemaron_Lovina_Beach_Buleleng_District_Buleleng_Regency_Bali.html"
             rel="nofollow">
            <img src="https://www.tripadvisor.com/img/cdsi/img2/awards/v2/tchotel_2020_L-14348-2.png"
                 alt="Tripadvisor Certificate of Excellence" class="widCOEImg" id="CDSWIDCOELOGO">
          </a>
        </div>
      </div>
      <script async src="https://www.jscache.com/wejs?wtype=certificateOfExcellence&amp;uniq=288&amp;locationId=2287530&amp;lang=en_US&amp;year=2020&amp;display_version=2" data-loadtrk="" onload="this.loadtrk=true"></script>
    </div>
  </div>
</div><p>© 1000 Dream Bungalow. A little paradise in North Bali. · <a href="{{ request()->getScheme().'://'.config('domain.restaurant') }}" target="_blank" rel="noopener">1000 Dream Restaurant</a></p><a href="{{ route('hotel.home') }}">Back to home ↑</a></footer>
@endsection
