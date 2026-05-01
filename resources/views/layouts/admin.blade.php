<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow,noarchive">

    <title>@yield('title', 'Admin') — WebCamp 2026</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head_styles')
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        @include('partials.sidebar_admin')

        <div class="flex flex-1 flex-col">
            @include('partials.topbar_admin')

            <main id="main" class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                @if (session('status'))
                    <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-gray-200 bg-white px-4 py-3 text-xs text-gray-500 sm:px-6 lg:px-8">
                Admin WebCamp 2026 · PTR Niger · {{ now()->format('Y') }}
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
