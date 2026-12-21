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
</head>
<body>
@yield('content')
@stack('scripts')
</body>
</html>
