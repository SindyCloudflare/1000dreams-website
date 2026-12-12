<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#F2DDB6">
  <meta name="description" content="@yield('meta_description', 'Discover the food, flavours and shared moments at 1000 Dream Restaurant in Lovina, North Bali.')">
  <title data-text="restaurant_page_title">@yield('title', '1000 Dream Restaurant | Lovina, Bali')</title>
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
</head>
<body class="@yield('body_class', 'restaurant-page')">
@yield('content')
@stack('scripts')
</body>
</html>
