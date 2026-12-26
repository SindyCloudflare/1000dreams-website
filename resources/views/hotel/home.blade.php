@extends('hotel.layouts.app')

@section('theme_color', '#102f27')
@section('meta_description', '1000 Dream Bungalow — a relaxed coastal hideaway in Lovina, North Bali.')
@section('title', '1000 Dream Bungalow | Lovina, Bali')

@push('structured_data')
@php
    $hotelSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Hotel',
        'name' => '1000 Dream Bungalow',
        'description' => 'A relaxed coastal hideaway in Lovina, North Bali.',
        'url' => route('hotel.home'),
        'telephone' => filled($contact?->whatsapp_number) ? '+'.$contact->whatsapp_number : null,
        'email' => $contact?->email,
        'address' => filled($contact?->address) ? [
            '@type' => 'PostalAddress',
            'streetAddress' => $contact->address,
            'addressLocality' => 'Lovina',
            'addressRegion' => 'Bali',
            'addressCountry' => 'ID',
        ] : null,
        'sameAs' => array_values(array_filter([
            $contact?->instagram_url,
            $contact?->facebook_url,
        ])),
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($hotelSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<main>
<section class="hero-shell" id="home">
<header class="site-header" id="top">
<a aria-label="1000 Dream Bungalow home" class="brand" href="#top">
<span class="brand-symbol">≈</span>
<span class="brand-mark">1000</span>
<span class="brand-copy"><b>DREAM BUNGALOW</b><small>LOVINA · BALI</small></span>
</a>
<nav aria-label="Main navigation" class="main-nav" id="mainNav">
<a class="active" href="#home">Home</a>
<a href="{{ route('hotel.rooms') }}#rooms">Rooms</a>
<a href="#story">Our Story</a>
<a href="#location">Location</a>
</nav>
<div class="header-tools">
<a class="header-cta" href="#contact">Contact us <span>↗</span></a>
<button aria-expanded="false" aria-label="Toggle navigation" class="menu-toggle" id="menuToggle"><span></span><span></span></button>
</div>
</header>
@if ($heroSlides->isNotEmpty())
    <div class="hero-slideshow">
        @foreach ($heroSlides as $index => $slide)
            <div class="hero-slide{{ $loop->first ? ' is-active' : '' }}" data-hero-slide="{{ $loop->index }}">
                <img alt="{{ $slide->image_alt ?: 'Ocean waves along the coast of Bali' }}" class="hero-bg" data-image="hero_{{ $loop->index }}" data-zoomable src="{{ $slide->resolvedImageUrl() }}"/>
                <div class="hero-shade"></div>
                <div class="hero-content">
                    <p class="eyebrow light">A QUIETER CORNER OF NORTH BALI</p>
                    <h1 data-text="hero_title">A quieter<br/><em>edge of the sea.</em></h1>
                    <p class="hero-intro" data-text="hero_description">A peaceful coastal hideaway shaped by warm Balinese hospitality, gentle ocean days and thoughtful dining.</p>
                    <div class="hero-actions">
                        <a class="button button-light" href="#experiences">Discover our place <span>↗</span></a>
                    </div>
                </div>
            </div>
        @endforeach
        @if ($heroSlides->count() > 1)
            <button class="hero-slide-prev" aria-label="Previous slide">‹</button>
            <button class="hero-slide-next" aria-label="Next slide">›</button>
            <div class="hero-slide-dots">
                @foreach ($heroSlides as $index => $slide)
                    <button class="hero-slide-dot{{ $loop->first ? ' is-active' : '' }}" data-hero-dot="{{ $loop->index }}" aria-label="Go to slide {{ $loop->iteration }}"></button>
                @endforeach
            </div>
        @endif
    </div>
@else
    <img alt="Ocean waves along the coast of Bali" class="hero-bg" data-image="hero" data-zoomable src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&amp;fit=crop&amp;w=2200&amp;q=88"/>
    <div class="hero-shade"></div>
    <div class="hero-content">
        <p class="eyebrow light">A QUIETER CORNER OF NORTH BALI</p>
        <h1 data-text="hero_title">A quieter<br/><em>edge of the sea.</em></h1>
        <p class="hero-intro" data-text="hero_description">A peaceful coastal hideaway shaped by warm Balinese hospitality, gentle ocean days and thoughtful dining.</p>
        <div class="hero-actions">
            <a class="button button-light" href="#experiences">Discover our place <span>↗</span></a>
        </div>
    </div>
@endif
<div class="hero-caption"><span>1000 DREAM BUNGALOW</span><i></i><span>LOVINA · NORTH BALI</span></div>
</section>
<section class="experience-section section-wrap" id="experiences">
<div class="section-heading featured-heading">
<div><p class="eyebrow">EXPLORE 1000 DREAM</p><h2 data-text="featured_heading_h2_1">Find your own<br/><em>island rhythm.</em></h2></div>
<p class="section-lead" data-text="section_lead_1">
  From restful bungalow stays to little adventures around Lovina,
  discover the experiences waiting for you in North Bali.
</p>
</div>
<div class="featured-grid">
@php
    $roomsExperience = $experienceCards->get(0);
    $activitiesExperience = $experienceCards->get(1);
@endphp
<a class="featured-card" href="{{ route('hotel.rooms') }}">
<img alt="{{ $roomsExperience?->image_alt ?: 'Warm tropical bungalow bedroom' }}" data-image="home_image_2" data-zoomable src="{{ $roomsExperience?->resolvedImageUrl() ?? 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&amp;fit=crop&amp;w=900&amp;q=85' }}"/>
<div class="featured-card-body"><h3 data-text="featured_card_h3_1">Our Rooms</h3><p data-text="featured_card_body_p_1">Find a comfortable space for your time in Lovina.</p><span class="feature-pill">View room types <b>→</b></span></div>
</a>
<a class="featured-card" href="#activities">
<img alt="{{ $activitiesExperience?->image_alt ?: 'Outdoor activities and experiences in Bali' }}" data-image="home_image_4" data-zoomable src="{{ $activitiesExperience?->resolvedImageUrl() ?? 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&amp;fit=crop&amp;w=900&amp;q=85' }}"/>
<div class="featured-card-body"><h3 data-text="featured_card_h3_3">Our Activities</h3><p data-text="featured_card_body_p_3">Little moments and activities to enjoy during your stay.</p><span class="feature-pill">Explore activities <b>→</b></span></div>
</a>
</div>
</section>
<section class="story-section section-wrap" id="story">
<div class="story-copy"><p class="eyebrow">A PLACE TO FEEL AT HOME</p><h2 data-text="story_title">Find your place in the sun.</h2><p data-text="story_text">Set along the peaceful coast of Lovina, 1000 Dream Bungalow brings together warm Balinese hospitality, relaxed stays and thoughtful dining. Come for a little escape, stay for the moments that make it memorable.</p><a class="button button-outline" href="#location">A little about us <span>↗</span></a></div>
<div class="story-photo"><img alt="{{ $storyContent?->image_alt ?: 'A calm and welcoming bungalow room' }}" data-image="story" data-zoomable src="{{ $storyContent?->resolvedImageUrl() ?? 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&amp;fit=crop&amp;w=1400&amp;q=85' }}"/><div class="photo-caption">A WARM WELCOME IN LOVINA <span>01 / 03</span></div></div>
</section>
<section class="features-band" id="stay">
<div class="feature"><span class="feature-icon">⌂</span><h3 data-text="feature_h3_1">Comfortable stays</h3><p data-text="feature_p_1">Unwind in a relaxed setting made for rest.</p></div>
<div class="feature"><span class="feature-icon">✳</span><h3 data-text="feature_h3_2">Thoughtful dining</h3><p data-text="feature_p_2">Good food and easy moments around the table.</p></div>
<div class="feature"><span class="feature-icon">≈</span><h3 data-text="feature_h3_3">Coastal moments</h3><p data-text="feature_p_3">Enjoy the gentle pace of North Bali.</p></div>
<div class="feature"><span class="feature-icon">⌖</span><h3 data-text="feature_h3_4">Lovina location</h3><p data-text="feature_p_4">A peaceful base to discover the north coast.</p></div>
</section>
<section class="offer-section section-wrap">
<div class="offer-image"><img alt="{{ $offerContent?->image_alt ?: 'A peaceful pool surrounded by tropical greenery' }}" data-image="offer" data-zoomable src="{{ $offerContent?->resolvedImageUrl() ?? 'https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?auto=format&amp;fit=crop&amp;w=1400&amp;q=85' }}"/></div>
<div class="offer-copy"><p class="eyebrow light">MAKE TIME FOR YOURSELF</p><h2 data-text="stay_title">Make a little more room for slow days.</h2><p data-text="stay_description">Planning a longer escape? Get in touch with our team and let us help you plan your stay.</p><a class="button button-light" href="{{ $contact?->whatsappUrl() ?? 'https://wa.me/6281339748844' }}" rel="noopener" target="_blank">Enquire with us <span>↗</span></a></div>
</section>
<section class="activities-section section-wrap" id="activities">
<div class="section-heading activities-heading">
<div><p class="eyebrow">MAKE THE MOST OF YOUR STAY</p><h2 data-text="activities_heading_h2_1">Little moments,<br/><em>lovely memories.</em></h2></div>
<p class="section-lead" data-text="section_lead_2">Discover simple ways to enjoy your time at 1000 Dream Bungalow and around the Lovina coast.</p>
</div>
<div class="activities-grid">
@if ($galleryItems->isNotEmpty())
@foreach ($galleryItems as $index => $item)
@php
    $isLarge = $item->is_featured || ($loop->first && ! $galleryItems->contains('is_featured', true));
@endphp
<article class="activity-card{{ $isLarge ? ' activity-card-large' : '' }}"><img alt="{{ $item->image_alt ?: $item->title }}" data-image="home_image_{{ 7 + $index }}" data-zoomable src="{{ $item->resolvedImageUrl() }}"/><div class="activity-caption"><span data-text="activity_caption_span_{{ $index + 1 }}">{{ $item->eyebrow }}</span><h3 data-text="activity_caption_h3_{{ $index + 1 }}">{{ $item->title }}</h3></div></article>
@endforeach
@else
<article class="activity-card activity-card-large"><img alt="Relaxing by the ocean" data-image="home_image_7" data-zoomable src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&amp;fit=crop&amp;w=1200&amp;q=85"/><div class="activity-caption"><span data-text="activity_caption_span_1">01 / COASTAL MOMENTS</span><h3 data-text="activity_caption_h3_1">Slow days by the sea</h3></div></article>
<article class="activity-card"><img alt="Tropical beach and ocean" data-image="home_image_8" data-zoomable src="https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&amp;fit=crop&amp;w=900&amp;q=85"/><div class="activity-caption"><span data-text="activity_caption_span_2">02 / OUTDOOR TIME</span><h3 data-text="activity_caption_h3_2">Enjoy the coast</h3></div></article>
<article class="activity-card"><img alt="Dining experience" data-image="home_image_9" data-zoomable src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&amp;fit=crop&amp;w=900&amp;q=85"/><div class="activity-caption"><span data-text="activity_caption_span_3">03 / GOOD FOOD</span><h3 data-text="activity_caption_h3_3">Dining together</h3></div></article>
<article class="activity-card"><img alt="Exploring a tropical destination" data-image="home_image_10" data-zoomable src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&amp;fit=crop&amp;w=900&amp;q=85"/><div class="activity-caption"><span data-text="activity_caption_span_4">04 / EXPLORE LOVINA</span><h3 data-text="activity_caption_h3_4">Discover North Bali</h3></div></article>
@endif
</div>
</section>
<section class="location-section section-wrap" id="location">
<div class="location-copy"><p class="eyebrow">{{ $contact?->location_eyebrow ?? 'FIND YOUR WAY TO US' }}</p><h2 data-text="dining_title">{!! strip_tags($contact?->location_title ?? 'A little closer to <em>the sea.</em>', '<em><br><strong>') !!}</h2><p data-text="dining_description">{{ $contact?->address ?? '1000 Dream Bungalow · Lovina, North Bali, Indonesia' }}</p><a class="text-link dark-link" href="{{ $contact?->google_maps_url ?? 'https://www.google.com/maps/search/?api=1&query=1000%20Dream%20Bungalow%20Pemaron%20Lovina%20Bali' }}" rel="noopener" target="_blank">Open directions in Google Maps ↗</a></div>
<div class="map-frame"><iframe allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="{{ $contact?->google_maps_embed_url ?? 'https://www.google.com/maps?q=1000%20Dream%20Bungalow%20Pemaron%20Lovina%20Bali&output=embed' }}" title="Map showing 1000 Dream Bungalow in Lovina, Bali"></iframe></div>
</section>
<section class="contact-strip" id="contact"><div><p class="eyebrow light" data-text="contact_strip_eyebrow_1">{{ $contact?->contact_eyebrow ?? 'WE WOULD LOVE TO HEAR FROM YOU' }}</p><h2 data-text="contact_title">{{ $contact?->contact_title ?? 'Your Lovina escape starts here.' }}</h2></div><a class="button button-light" href="{{ $contact?->whatsappUrl() ?? 'https://wa.me/6281339748844' }}" rel="noopener" target="_blank">{{ $contact?->contact_cta_label ?? 'Get in touch' }} <span>↗</span></a></section>
</main>
<footer class="site-footer"><a class="brand footer-brand" href="#top"><span class="brand-mark">1000</span><span class="brand-copy"><b>DREAM BUNGALOW</b><small>LOVINA · BALI</small></span></a>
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
</div><p>© 1000 Dream Bungalow. A little paradise in North Bali. · <a href="{{ request()->getScheme().'://'.config('domain.restaurant') }}" target="_blank" rel="noopener">1000 Dream Restaurant</a></p><a href="#top">Back to top ↑</a></footer>
@endsection

@push('scripts')
<script src="{{ asset('assets/hotel/site.js') }}"></script>
@if ($heroSlides->count() > 1)
<script>
(function () {
  var slides = document.querySelectorAll('[data-hero-slide]');
  var dots = document.querySelectorAll('[data-hero-dot]');
  var prevBtn = document.querySelector('.hero-slide-prev');
  var nextBtn = document.querySelector('.hero-slide-next');
  var current = 0;
  var total = slides.length;
  var interval;

  function showSlide(index) {
    if (index < 0) index = total - 1;
    if (index >= total) index = 0;

    slides.forEach(function (slide, i) {
      slide.classList.toggle('is-active', i === index);
    });
    dots.forEach(function (dot, i) {
      dot.classList.toggle('is-active', i === index);
    });

    current = index;
  }

  function nextSlide() {
    showSlide(current + 1);
  }

  function startInterval() {
    interval = setInterval(nextSlide, 5000);
  }

  function stopInterval() {
    clearInterval(interval);
  }

  dots.forEach(function (dot) {
    dot.addEventListener('click', function () {
      var idx = parseInt(dot.getAttribute('data-hero-dot'), 10);
      showSlide(idx);
      stopInterval();
      startInterval();
    });
  });

  if (prevBtn) {
    prevBtn.addEventListener('click', function (e) {
      e.preventDefault();
      showSlide(current - 1);
      stopInterval();
      startInterval();
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', function (e) {
      e.preventDefault();
      showSlide(current + 1);
      stopInterval();
      startInterval();
    });
  }

  showSlide(0);
  startInterval();
})();
</script>
@endif
@endpush
