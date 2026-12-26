@extends('restaurant.layouts.app')

@push('structured_data')
@php
    $restaurantSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Restaurant',
        'name' => '1000 Dream Restaurant',
        'description' => 'Discover the food, flavours and shared moments at 1000 Dream Restaurant in Lovina, North Bali.',
        'url' => route('restaurant.home'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Lovina',
            'addressRegion' => 'Bali',
            'addressCountry' => 'ID',
        ],
        'hasMenu' => [
            '@type' => 'Menu',
            'name' => '1000 Dream Restaurant Menu',
            'hasMenuSection' => [
                '@type' => 'MenuSection',
                'name' => 'Menu Highlights',
                'hasMenuItem' => $menuItems->values()->map(fn ($item) => array_filter([
                    '@type' => 'MenuItem',
                    'name' => $item->name,
                    'description' => $item->description,
                    'image' => $item->image_url,
                ]))->all(),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($restaurantSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<main>
  <!-- HERO: uses the same framed, floating-header composition as the hotel homepage -->
  <section class="hero-shell restaurant-hero" id="home">
    <header class="site-header" id="top">
      <a class="brand" href="#home" aria-label="1000 Dream Restaurant home">
        <span class="brand-symbol" aria-hidden="true">✦</span>
        <span class="brand-mark">1000</span>
        <span class="brand-copy">
          <b data-text="restaurant_brand_name">DREAM RESTAURANT</b>
          <small data-text="restaurant_brand_location">LOVINA · NORTH BALI</small>
        </span>
      </a>
      <nav class="main-nav" id="mainNav" aria-label="Main navigation">
        <a class="active" href="#home" data-text="restaurant_nav_home">Home</a>
        <a href="#menu" data-text="restaurant_nav_menu">Our Menu</a>
        <a href="#moments" data-text="restaurant_nav_moments">Moments</a>
        <a href="#story" data-text="restaurant_nav_story">Our Story</a>
        <a href="#location" data-text="restaurant_nav_location">Location</a>
      </nav>
      <div class="header-tools">
        <a class="header-cta" href="#visit"><span data-text="restaurant_nav_cta">Find a Table</span><span aria-hidden="true">↗</span></a>
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation" aria-expanded="false"><span></span><span></span></button>
      </div>
    </header>

    @if ($heroSlides->isNotEmpty())
        <img class="hero-bg" data-image="restaurant_hero_image" data-zoomable
          src="{{ $heroSlides->first()->resolvedImageUrl() }}"
          alt="{{ $heroSlides->first()->image_alt ?: 'Warmly lit restaurant dining room with tables set for dinner' }}"/>
    @else
        <img class="hero-bg" data-image="restaurant_hero_image" data-zoomable
          src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2200&q=88"
          alt="Warmly lit restaurant dining room with tables set for dinner"/>
    @endif
    <div class="hero-shade" aria-hidden="true"></div>
    <div class="hero-content">
      <p class="eyebrow light" data-text="restaurant_hero_eyebrow">GOOD FOOD · SLOW MOMENTS · LOVINA</p>
      <h1 data-text="restaurant_hero_title">A table for<br><em>beautiful moments.</em></h1>
      <p class="hero-intro" data-text="restaurant_hero_description">Gather close, savour every bite, and let the island set the pace.</p>
      <div class="hero-actions">
        <a class="button button-light" href="#menu"><span data-text="restaurant_hero_button">Discover our menu</span><span aria-hidden="true">↗</span></a>
      </div>
    </div>
    <div class="hero-caption">
      <span data-text="restaurant_hero_caption_left">1000 DREAM RESTAURANT</span><i aria-hidden="true"></i>
      <span data-text="restaurant_hero_caption_right">PEMARON · LOVINA</span>
    </div>
  </section>

  <!-- STORY -->
  @php
    $displayStorySlides = isset($storySlides) && $storySlides->isNotEmpty()
      ? $storySlides->map(fn ($slide, $index) => [
          'image' => $slide->resolvedImageUrl(),
          'alt' => $slide->image_alt ?: ($slide->caption ?: '1000 Dream Restaurant dining space'),
          'caption' => $slide->caption,
          'image_key' => $index === 0 ? 'restaurant_story_image' : 'restaurant_story_image_' . ($index + 1),
          'alt_key' => $index === 0 ? 'restaurant_story_alt' : 'restaurant_story_alt_' . ($index + 1),
          'caption_key' => $index === 0 ? 'restaurant_story_caption' : 'restaurant_story_caption_' . ($index + 1),
        ])->all()
      : [
          [
            'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=85',
            'alt' => 'Restaurant dining space with warm natural details',
            'caption' => 'A warm welcome, served daily.',
            'image_key' => 'restaurant_story_image',
            'alt_key' => 'restaurant_story_alt',
            'caption_key' => 'restaurant_story_caption',
          ],
        ];
    $hasMultipleStorySlides = count($displayStorySlides) > 1;
  @endphp
  <section class="restaurant-story section-wrap" id="story">
    <div class="restaurant-story-copy">
      <p class="eyebrow" data-text="restaurant_story_eyebrow">A PLACE AROUND THE TABLE</p>
      <h2 data-text="restaurant_story_title">Good food brings<br><em>us together.</em></h2>
      <p data-text="restaurant_story_description">From easy breakfasts to relaxed dinners, 1000 Dream Restaurant is a place to slow down, share a meal and enjoy the warmth of North Bali.</p>
      <a class="restaurant-text-link" href="#menu"><span data-text="restaurant_story_link">Explore what’s cooking</span><b aria-hidden="true">↗</b></a>
    </div>
    <div class="restaurant-story-photo restaurant-story-slider" data-story-slider data-autoplay-interval="4800" role="region" aria-roledescription="carousel" aria-label="A place around the table photos">
      <div class="story-slides-track" data-story-track>
        @foreach($displayStorySlides as $slideIndex => $slide)
          <figure class="story-slide{{ $slideIndex === 0 ? ' is-active' : '' }}" data-story-slide aria-hidden="{{ $slideIndex === 0 ? 'false' : 'true' }}">
            <img data-image="{{ $slide['image_key'] }}" data-zoomable src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" data-alt="{{ $slide['alt_key'] }}">
            @if(filled($slide['caption']))
              <figcaption data-text="{{ $slide['caption_key'] }}">{{ $slide['caption'] }}</figcaption>
            @endif
          </figure>
        @endforeach
      </div>
      @if($hasMultipleStorySlides)
        <button class="story-slider-btn story-slider-prev" type="button" data-story-prev aria-label="Previous photo">‹</button>
        <button class="story-slider-btn story-slider-next" type="button" data-story-next aria-label="Next photo">›</button>
        <div class="story-slider-dots" role="tablist" aria-label="Choose a photo">
          @foreach($displayStorySlides as $slideIndex => $slide)
            <button
              class="story-slider-dot{{ $slideIndex === 0 ? ' is-active' : '' }}"
              type="button"
              data-story-dot="{{ $slideIndex }}"
              aria-label="Go to photo {{ $slideIndex + 1 }}"
              aria-selected="{{ $slideIndex === 0 ? 'true' : 'false' }}"
            ></button>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <!-- MENU -->
  @php
    $displayMenuItems = isset($menuItems) && $menuItems->isNotEmpty()
      ? $menuItems->map(function ($item, $index) {
          $num = $index + 1;
          return [
              'category_label' => $item->category_label ?: sprintf('%02d / DISH', $num),
              'name' => $item->name,
              'description' => $item->description,
              'price_label' => $item->price_label ?: 'Ask for today’s price',
              'image' => $item->resolvedImageUrl(),
              'alt' => $item->image_alt ?: $item->name,
              'image_key' => 'restaurant_menu_image_' . $num,
              'alt_key' => 'restaurant_menu_alt_' . $num,
              'index_key' => 'restaurant_menu_index_' . $num,
              'name_key' => 'restaurant_menu_name_' . $num,
              'desc_key' => 'restaurant_menu_desc_' . $num,
              'price_key' => 'restaurant_menu_price_' . $num,
              'variants' => $item->activeVariants->map(fn ($variant) => [
                  'name' => $variant->name,
                  'price_label' => filled($variant->price_label)
                      ? $variant->price_label
                      : ($item->price_label ?: 'Ask for today’s price'),
              ])->values()->all(),
          ];
      })->all()
      : [
          [
              'category_label' => '01 / SIGNATURE',
              'name' => 'Grilled Catch of the Day',
              'description' => 'Fresh fish, bright citrus and seasonal sides.',
              'price_label' => 'Ask for today’s price',
              'image' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=900&q=85',
              'alt' => 'Fresh grilled fish served with vegetables',
              'image_key' => 'restaurant_menu_image_1',
              'alt_key' => 'restaurant_menu_alt_1',
              'index_key' => 'restaurant_menu_index_1',
              'name_key' => 'restaurant_menu_name_1',
              'desc_key' => 'restaurant_menu_desc_1',
              'price_key' => 'restaurant_menu_price_1',
              'variants' => [],
          ],
          [
              'category_label' => '02 / FRESH',
              'name' => 'Garden Fresh Bowl',
              'description' => 'Crisp greens, seasonal vegetables and a light dressing.',
              'price_label' => 'Ask for today’s price',
              'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85',
              'alt' => 'Fresh salad bowl with colourful vegetables',
              'image_key' => 'restaurant_menu_image_2',
              'alt_key' => 'restaurant_menu_alt_2',
              'index_key' => 'restaurant_menu_index_2',
              'name_key' => 'restaurant_menu_name_2',
              'desc_key' => 'restaurant_menu_desc_2',
              'price_key' => 'restaurant_menu_price_2',
              'variants' => [],
          ],
          [
              'category_label' => '03 / FAVOURITE',
              'name' => 'Creamy Alfredo Pasta',
              'description' => 'Silky cream sauce, fresh herbs and parmesan.',
              'price_label' => 'Ask for today’s price',
              'image' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=85',
              'alt' => 'Pasta served with herbs and parmesan',
              'image_key' => 'restaurant_menu_image_3',
              'alt_key' => 'restaurant_menu_alt_3',
              'index_key' => 'restaurant_menu_index_3',
              'name_key' => 'restaurant_menu_name_3',
              'desc_key' => 'restaurant_menu_desc_3',
              'price_key' => 'restaurant_menu_price_3',
              'variants' => [],
          ],
          [
              'category_label' => '04 / DESSERT',
              'name' => 'Chocolate Delight',
              'description' => 'A rich little treat to end on a sweet note.',
              'price_label' => 'Ask for today’s price',
              'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=85',
              'alt' => 'Chocolate dessert served on a plate',
              'image_key' => 'restaurant_menu_image_4',
              'alt_key' => 'restaurant_menu_alt_4',
              'index_key' => 'restaurant_menu_index_4',
              'name_key' => 'restaurant_menu_name_4',
              'desc_key' => 'restaurant_menu_desc_4',
              'price_key' => 'restaurant_menu_price_4',
              'variants' => [],
          ],
      ];
  @endphp
  <section class="restaurant-menu section-wrap" id="menu">
    <div class="section-heading restaurant-section-heading">
      <div>
        <p class="eyebrow" data-text="restaurant_menu_eyebrow">FROM OUR KITCHEN</p>
        <h2 data-text="restaurant_menu_title">Flavours to<br><em>look forward to.</em></h2>
      </div>
      <p class="section-lead" data-text="restaurant_menu_description">A little something for every appetite. Explore a selection of favourites and ask our team about today’s specials.</p>
    </div>
    <div class="restaurant-menu-grid">
      @foreach($displayMenuItems as $dish)
        @php
          $firstVariantPrice = !empty($dish['variants']) ? $dish['variants'][0]['price_label'] : $dish['price_label'];
        @endphp
        <article class="restaurant-dish-card" data-dish-card>
          <div class="dish-image"><img data-image="{{ $dish['image_key'] }}" data-zoomable src="{{ $dish['image'] }}" alt="{{ $dish['alt'] }}" data-alt="{{ $dish['alt_key'] }}"></div>
          <div class="dish-copy">
            <p class="dish-index" data-text="{{ $dish['index_key'] }}">{{ $dish['category_label'] }}</p>
            <h3 data-text="{{ $dish['name_key'] }}">{{ $dish['name'] }}</h3>
            <p data-text="{{ $dish['desc_key'] }}">{{ $dish['description'] }}</p>
            @if(!empty($dish['variants']))
              <div class="dish-variants" role="group" aria-label="{{ $dish['name'] }} variants">
                @foreach($dish['variants'] as $variantIndex => $variant)
                  <button
                    type="button"
                    class="dish-variant-pill{{ $variantIndex === 0 ? ' is-active' : '' }}"
                    data-variant-btn
                    data-variant-price="{{ $variant['price_label'] }}"
                    aria-pressed="{{ $variantIndex === 0 ? 'true' : 'false' }}"
                  >{{ $variant['name'] }}</button>
                @endforeach
              </div>
            @endif
            <strong data-text="{{ $dish['price_key'] }}" data-dish-price>{{ $firstVariantPrice }}</strong>
          </div>
        </article>
      @endforeach
    </div>
    <p class="restaurant-menu-note" data-text="restaurant_menu_note">Our menu and availability may change with the season. Please ask our team for the latest selection.</p>
  </section>

  <!-- MOMENTS GALLERY -->
  <section class="restaurant-moments section-wrap" id="moments">
    <div class="section-heading restaurant-section-heading moments-title-row">
      <div><p class="eyebrow" data-text="restaurant_moments_eyebrow">LITTLE MOMENTS, SHARED</p><h2 data-text="restaurant_moments_title">Stay for the food.<br><em>Remember the feeling.</em></h2></div>
      <p class="section-lead" data-text="restaurant_moments_description">A glimpse of the plates, people and places that make time around the table special.</p>
    </div>
    <div class="restaurant-gallery">
      @php
        $momentCaptions = [
          'A place to gather',
          'Fresh from the kitchen',
          'Evenings around the table',
          'A little island freshness',
          'Made for lingering',
        ];
        $momentFallbacks = [
          'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=85',
          'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=85',
          'https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=900&q=85',
          'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=85',
          'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85',
        ];
        $momentAlts = [
          'Restaurant interior ready for guests',
          'Freshly prepared food on a table',
          'Cosy restaurant table setting',
          'Fresh ingredients prepared for a meal',
          'Restaurant dining room in warm evening light',
        ];
      @endphp
      @foreach ($momentCaptions as $index => $caption)
        @php
          $moment = $momentItems->get($index);
          $momentImage = $moment?->resolvedImageUrl() ?? ($momentFallbacks[$index] ?? null);
          $momentAlt = $moment?->image_alt ?? ($momentAlts[$index] ?? 'Restaurant moment');
          $momentTall = $index === 0 ? ' gallery-item-tall' : '';
        @endphp
        <figure class="gallery-item{{ $momentTall }}"><img data-image="restaurant_moment_image_{{ $index + 1 }}" data-zoomable src="{{ $momentImage }}" alt="{{ $momentAlt }}" data-alt="restaurant_moment_alt_{{ $index + 1 }}"><figcaption data-text="restaurant_moment_caption_{{ $index + 1 }}">{{ $caption }}</figcaption></figure>
      @endforeach
    </div>
    <p class="gallery-note" data-text="restaurant_gallery_note">Good food, familiar faces and moments worth keeping.</p>
  </section>


  <!-- LOCATION MAP -->
  <section class="restaurant-location section-wrap" id="location">
    <div class="section-heading restaurant-section-heading">
      <div>
        <p class="eyebrow" data-text="restaurant_location_eyebrow">FIND YOUR WAY HERE</p>
        <h2 data-text="restaurant_location_title">A little corner<br><em>of North Bali.</em></h2>
      </div>
      <p class="section-lead" data-text="restaurant_location_description">Find us in Pemaron, just outside Lovina. We look forward to welcoming you.</p>
    </div>
    <div class="restaurant-map-frame">
      <iframe title="Map showing 1000 Dream Restaurant in Pemaron, Lovina, North Bali"
        src="https://maps.google.com/maps?q=-8.12921%2C115.06019&z=16&ie=UTF8&iwloc=&output=embed"
        loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      <a class="restaurant-map-link" href="https://www.google.com/maps/search/?api=1&query=1000+Dream+Restaurant%2C+Pemaron%2C+Lovina%2C+Bali+81119" target="_blank" rel="noopener">
        <span data-text="restaurant_location_open_map">Open in Google Maps</span><b aria-hidden="true">↗</b>
      </a>
    </div>
  </section>

  <!-- VISIT / RESERVATION -->
  <section class="restaurant-visit section-wrap" id="visit">
    <div class="restaurant-visit-copy">
      <p class="eyebrow light" data-text="restaurant_visit_eyebrow">COME AS YOU ARE</p>
      <h2 data-text="restaurant_visit_title">Your table is<br><em>waiting.</em></h2>
      <p data-text="restaurant_visit_description">Planning a meal with us? Get in touch and our team will be happy to help.</p>
      <div class="restaurant-visit-details">
        <span data-text="restaurant_visit_location">Pemaron · Lovina · North Bali</span>
        <span data-text="restaurant_visit_hours">Please contact us for opening hours.</span>
      </div>
    </div>
    <a class="button button-light" href="https://wa.me/6281339748844" target="_blank" rel="noopener"><span data-text="restaurant_visit_button">Enquire on WhatsApp</span><span aria-hidden="true">↗</span></a>
  </section>
</main>

<footer class="site-footer restaurant-footer">
  <div class="restaurant-footer-main">
    <a class="brand footer-brand" href="#top">
      <span class="brand-mark">1000</span>
      <span class="brand-copy">
        <b data-text="restaurant_footer_brand">DREAM RESTAURANT</b>
        <small data-text="restaurant_footer_location">LOVINA · NORTH BALI</small>
      </span>
    </a>

    <div class="restaurant-footer-awards">
      <h3 class="restaurant-footer-award-title">Award</h3>
      <div class="restaurant-footer-award-list">
        <div class="restaurant-tripadvisor-award">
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

        <div class="restaurant-tripadvisor-award">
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
    </div>

    <a class="footer-back-top" href="#top" data-text="restaurant_footer_back">Back to top ↑</a>
  </div>
  <div class="restaurant-footer-bottom">
    <p data-text="restaurant_footer_copy">© 1000 Dream Restaurant. Good food and slow moments in North Bali. · <a href="{{ request()->getScheme().'://'.config('domain.hotel') }}" target="_blank" rel="noopener">1000 Dream Bungalow</a></p>
    <a href="https://www.tripadvisor.com/" target="_blank" rel="noopener noreferrer">Tripadvisor</a>
  </div>
</footer>
@endsection

@push('scripts')
<script src="{{ asset('assets/restaurant/restaurant.js') }}"></script>
@endpush
