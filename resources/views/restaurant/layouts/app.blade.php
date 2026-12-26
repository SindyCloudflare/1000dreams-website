<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#F2DDB6">
  <meta name="description" content="@yield('meta_description', 'Discover the food, flavours and shared moments at 1000 Dream Restaurant in Lovina, North Bali.')">
  <title data-text="restaurant_page_title">@yield('title', '1000 Dream Restaurant | Lovina, Bali')</title>
  <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
  <link rel="shortcut icon" href="/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
  <link rel="manifest" href="/site.webmanifest" />
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:site_name" content="1000 Dream Restaurant">
  <meta property="og:title" content="@yield('title', '1000 Dream Restaurant | Lovina, Bali')">
  <meta property="og:description" content="@yield('meta_description', 'Discover the food, flavours and shared moments at 1000 Dream Restaurant in Lovina, North Bali.')">
  <meta property="og:url" content="{{ url()->current() }}">
  @hasSection('og_image')
  <meta property="og:image" content="@yield('og_image')">
  @endif
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', '1000 Dream Restaurant | Lovina, Bali')">
  <meta name="twitter:description" content="@yield('meta_description', 'Discover the food, flavours and shared moments at 1000 Dream Restaurant in Lovina, North Bali.')">
  @hasSection('og_image')
  <meta name="twitter:image" content="@yield('og_image')">
  @endif
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;500;600;700&family=Vollkorn:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/restaurant/base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/restaurant/subpages.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/restaurant/restaurant.css') }}">
  @stack('styles')
  @stack('structured_data')
<style>
.lightbox {
  position: fixed;
  inset: 0;
  z-index: 9999;
  visibility: hidden;
  align-items: center;
  justify-content: center;
  background: rgba(0,0,0,0.9);
  padding: 1rem;
  box-sizing: border-box;
  opacity: 0;
  transition: opacity 0.3s ease;
  pointer-events: none;
}
.lightbox.open {
  visibility: visible;
  opacity: 1;
  pointer-events: auto;
  display: flex;
}
.lightbox img.lightbox-image {
  max-width: 95vw;
  max-height: 90vh;
  object-fit: contain;
  box-shadow: 0 0 20px rgba(0,0,0,0.5);
  transform: scale(0.9);
  opacity: 0;
  transition: transform 0.4s ease, opacity 0.4s ease;
}
.lightbox.open img.lightbox-image {
  transform: scale(1);
  opacity: 1;
}
.lightbox .lightbox-close {
  position: absolute;
  top: 1rem;
  right: 1.5rem;
  width: 2.5rem;
  height: 2.5rem;
  background: rgba(0,0,0,0.7);
  color: #fff;
  border: none;
  border-radius: 50%;
  font-size: 1.5rem;
  line-height: 1;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10000;
}
.lightbox .lightbox-close:hover {
  background: rgba(0,0,0,0.9);
}
.lightbox .lightbox-caption {
  position: absolute;
  bottom: 1.5rem;
  left: 0;
  right: 0;
  color: #fff;
  font-size: 0.9rem;
  text-align: center;
  pointer-events: none;
}
</style>
</head>
<body class="@yield('body_class', 'restaurant-page')">
@yield('content')
@stack('scripts')
<script>
(function(){
  var lightbox = document.createElement('div');
  lightbox.className = 'lightbox';
  lightbox.innerHTML = '\
    <button class="lightbox-close" aria-label="Close">&times;</button>\
    <img class="lightbox-image" alt="Zoomed image">\
    <p class="lightbox-caption"></p>\
  ';
  document.body.appendChild(lightbox);

  var closeBtn = lightbox.querySelector('.lightbox-close');
  var lightboxImg = lightbox.querySelector('.lightbox-image');
  var caption = lightbox.querySelector('.lightbox-caption');

  function openLightbox(src, alt) {
    lightboxImg.src = src;
    lightboxImg.alt = alt || '';
    caption.textContent = alt || '';
    lightbox.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    lightbox.classList.remove('open');
    document.body.style.overflow = '';
    setTimeout(function(){
      lightboxImg.src = '';
      caption.textContent = '';
    }, 400);
  }

  document.querySelectorAll('img[data-zoomable]').forEach(function(img){
    img.style.cursor = 'zoom-in';
    img.addEventListener('click', function(e){
      e.preventDefault();
      e.stopPropagation();
      var src = img.getAttribute('src');
      var dataImage = img.getAttribute('data-image');
      // data-image is a key/identifier, not a URL — only use it if it looks like an absolute URL
      if (! src && dataImage && /^https?:\/\//i.test(dataImage)) {
        src = dataImage;
      }
      openLightbox(src, img.getAttribute('alt'));
    });
  });

  closeBtn.addEventListener('click', closeLightbox);
  lightbox.addEventListener('click', function(e){
    if (e.target === lightbox) closeLightbox();
  });
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') closeLightbox();
  });
})();
</script>
</body>
</html>
