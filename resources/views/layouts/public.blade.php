<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'WebCamp 2026 — Concours étudiant PTR Niger')</title>
    <meta name="description" content="@yield('meta_description', 'Inscris-toi au WebCamp 2026 et tente de gagner un bon de formation chez PTR Niger. Vote pour ton candidat préféré.')">

    <meta property="og:site_name" content="WebCamp 2026">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', 'WebCamp 2026 — Concours étudiant PTR Niger')">
    <meta property="og:description" content="@yield('og_description', 'Inscris-toi, partage ton profil, fais voter pour toi.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.png'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'WebCamp 2026')">
    <meta name="twitter:description" content="@yield('og_description', 'Concours étudiant PTR Niger.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-default.png'))">
    @stack('head_meta')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head_styles')
</head>
<body class="min-h-screen flex flex-col bg-white text-gray-900 antialiased">
    @include('partials.header_public')

    <main id="main" class="flex-1 w-full">
        @yield('content')
    </main>

    @include('partials.footer_public')

    @stack('scripts')
</body>
</html>
