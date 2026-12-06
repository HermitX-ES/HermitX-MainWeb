<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'HermitX') — HermitX</title>
    <meta name="description" content="@yield('meta_description', __('app.meta.default_description'))"/>
    <link rel="canonical" href="{{ url()->current() }}"/>

    @php
        $ogTitle       = trim(\Illuminate\Support\Facades\View::yieldContent('og_title'))
                         ?: (trim(\Illuminate\Support\Facades\View::yieldContent('title')) ?: 'HermitX') . ' — HermitX';
        $ogDescription = trim(\Illuminate\Support\Facades\View::yieldContent('og_description'))
                         ?: __('app.meta.default_description');
        $ogImage       = trim(\Illuminate\Support\Facades\View::yieldContent('og_image'))
                         ?: asset('img/logo-negro.svg');
        $ogType        = trim(\Illuminate\Support\Facades\View::yieldContent('og_type')) ?: 'website';
        $ogLocale      = app()->getLocale() === 'es' ? 'es_ES' : 'en_GB';
    @endphp

    {{-- Open Graph --}}
    <meta property="og:type"        content="{{ $ogType }}"/>
    <meta property="og:site_name"   content="HermitX"/>
    <meta property="og:title"       content="{{ $ogTitle }}"/>
    <meta property="og:description" content="{{ $ogDescription }}"/>
    <meta property="og:url"         content="{{ url()->current() }}"/>
    <meta property="og:locale"      content="{{ $ogLocale }}"/>
    <meta property="og:image"       content="{{ $ogImage }}"/>

    {{-- Twitter / X --}}
    <meta name="twitter:card"        content="summary_large_image"/>
    <meta name="twitter:title"       content="{{ $ogTitle }}"/>
    <meta name="twitter:description" content="{{ $ogDescription }}"/>
    <meta name="twitter:image"       content="{{ $ogImage }}"/>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet"/>

    {{-- Tailwind (producción: compilado con Vite) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-bg-dark text-gray-200 font-sans antialiased">

{{-- NAVBAR --}}
<header class="sticky top-0 z-50 border-b border-border-dark bg-bg-dark/80 backdrop-blur-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">

        {{-- Logo --}}
        <a href="{{ route('home', app()->getLocale()) }}" class="flex items-center gap-3">
            <img src="/img/logo-negro.svg" alt="" class="h-12 invert"/>
            <img src="/img/hermitX-white.png" alt="HermitX" class="h-8"/>
        </a>

        {{-- Nav principal --}}
        <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('products.index', app()->getLocale()) }}"
               class="hover:text-primary transition-colors @if(request()->routeIs('products.*')) text-primary @endif">
                {{ __('app.nav.products') }}
            </a>
            <a href="{{ route('learn.index', app()->getLocale()) }}"
               class="hover:text-primary transition-colors @if(request()->routeIs('learn.*')) text-primary @endif">
                {{ __('app.nav.learn') }}
            </a>
            <a href="{{ route('portfolio.index', app()->getLocale()) }}"
               class="hover:text-primary transition-colors @if(request()->routeIs('portfolio.*')) text-primary @endif">
                {{ __('app.nav.portfolio') }}
            </a>
            <a href="{{ route('blog.index', app()->getLocale()) }}"
               class="hover:text-primary transition-colors @if(request()->routeIs('blog.*')) text-primary @endif">
                {{ __('app.nav.blog') }}
            </a>
            <a href="{{ route('services.index', app()->getLocale()) }}"
               class="hover:text-primary transition-colors">
                {{ __('app.nav.services') }}
            </a>
        </nav>

        {{-- Selector de idioma + contacto --}}
        <div class="flex items-center gap-4">
            {{-- Switch idioma --}}
            @php $otherLocale = app()->getLocale() === 'es' ? 'en' : 'es'; @endphp
            <a href="/{{ $otherLocale }}" class="text-sm text-gray-400 hover:text-white transition-colors uppercase">
                {{ $otherLocale }}
            </a>

            <a href="{{ route('contact.index', app()->getLocale()) }}"
               class="hidden sm:inline-flex items-center px-4 py-2 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary/90 transition-colors">
                {{ __('app.nav.contact') }}
            </a>
        </div>
    </div>
</header>

{{-- CONTENIDO PRINCIPAL --}}
<main>
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="border-t border-border-dark mt-24 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="/img/logo-negro.svg" alt="" class="h-10 invert"/>
                    <img src="/img/hermitX-white.png" alt="HermitX" class="h-7"/>
                </div>
                <p class="text-sm text-gray-400">{{ __('app.footer.tagline') }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium mb-3">{{ __('app.footer.links') }}</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="{{ route('products.index', app()->getLocale()) }}" class="hover:text-white">{{ __('app.nav.products') }}</a></li>
                    <li><a href="{{ route('learn.index', app()->getLocale()) }}" class="hover:text-white">{{ __('app.nav.learn') }}</a></li>
                    <li><a href="{{ route('portfolio.index', app()->getLocale()) }}" class="hover:text-white">{{ __('app.nav.portfolio') }}</a></li>
                    <li><a href="{{ route('blog.index', app()->getLocale()) }}" class="hover:text-white">{{ __('app.nav.blog') }}</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-medium mb-3">{{ __('app.footer.contact') }}</h4>
                <p class="text-sm text-gray-400">HermitX SLU<br/>
                Rúa Cruxa 10, O Milladoiro, 15895<br/>
                <a href="mailto:info@hermitx.es" class="hover:text-white">info@hermitx.es</a></p>
            </div>
        </div>
        <div class="border-t border-border-dark mt-8 pt-6 text-sm text-gray-500 text-center">
            © {{ date('Y') }} HermitX SLU. All rights reserved.
        </div>
    </div>
</footer>

<x-cookie-banner />
@stack('scripts')
</body>
</html>
