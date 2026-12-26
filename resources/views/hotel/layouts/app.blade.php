<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width,initial-scale=1" name="viewport"/>
<meta content="@yield('theme_color', '#102f27')" name="theme-color"/>
@hasSection('meta_description')
<meta content="@yield('meta_description')" name="description"/>
@endif
<title>@yield('title', '1000 Dream Bungalow | Lovina, Bali')</title>
<link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<link rel="shortcut icon" href="/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
<link rel="manifest" href="/site.webmanifest" />
<link rel="canonical" href="{{ url()->current() }}"/>
<meta property="og:type" content="@yield('og_type', 'website')"/>
<meta property="og:site_name" content="1000 Dream Bungalow"/>
<meta property="og:title" content="@yield('title', '1000 Dream Bungalow | Lovina, Bali')"/>
@hasSection('meta_description')
<meta property="og:description" content="@yield('meta_description')"/>
@endif
<meta property="og:url" content="{{ url()->current() }}"/>
@hasSection('og_image')
<meta property="og:image" content="@yield('og_image')"/>
@endif
<meta name="twitter:card" content="summary_large_image"/>
<meta name="twitter:title" content="@yield('title', '1000 Dream Bungalow | Lovina, Bali')"/>
@hasSection('meta_description')
<meta name="twitter:description" content="@yield('meta_description')"/>
@endif
@hasSection('og_image')
<meta name="twitter:image" content="@yield('og_image')"/>
@endif
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;500;600;700&amp;family=Vollkorn:ital,wght@0,400;0,500;0,600;1,400;1,500&amp;display=swap" rel="stylesheet"/>
<link href="{{ asset('assets/hotel/style.css') }}" rel="stylesheet"/>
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
<body>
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
