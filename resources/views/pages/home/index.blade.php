@extends('layouts.app')

@section('title', 'HermitX')
@section('meta_description', __('app.meta.default_description'))
@section('og_title', 'HermitX')
@section('og_description', __('app.meta.default_description'))

@section('content')

{{-- JSON-LD Organization --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Organization",
  "name": "HermitX",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('img/logo-negro.svg') }}",
  "description": "{{ __('app.meta.default_description') }}",
  "address": {
    "@@type": "PostalAddress",
    "streetAddress": "Rúa Cruxa 10",
    "addressLocality": "O Milladoiro",
    "postalCode": "15895",
    "addressCountry": "ES"
  },
  "contactPoint": {
    "@@type": "ContactPoint",
    "email": "info@hermitx.es",
    "contactType": "customer service"
  }
}
</script>

{{-- HERO --}}
<section class="relative overflow-hidden">

    {{-- Glows decorativos --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
        <div style="position:absolute;width:700px;height:700px;border-radius:50%;background:radial-gradient(circle,rgba(107,70,193,0.18) 0%,transparent 70%);top:-200px;right:-150px;"></div>
        <div style="position:absolute;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(6,214,160,0.08) 0%,transparent 70%);bottom:-100px;left:100px;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-20 lg:pt-32 lg:pb-28">

        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-primary/40 bg-primary/10 text-primary text-xs font-medium mb-8">
            <span class="w-1.5 h-1.5 rounded-full bg-accent inline-block" style="animation:pulse 2s cubic-bezier(0.4,0,0.6,1) infinite;"></span>
            {{ app()->getLocale() === 'es' ? 'Diseño electrónico · IoT · Makers' : 'Electronic Design · IoT · Makers' }}
        </div>

        {{-- Headline --}}
        <h1 class="text-5xl lg:text-7xl font-bold leading-tight tracking-tight text-white max-w-3xl">
            DIY Electronic<br/>
            <span class="text-primary">Modules</span> &amp;<br/>
            Engineering
        </h1>

        <p class="mt-6 text-lg text-gray-400 max-w-xl">
            {{ __('app.footer.tagline') }}
        </p>

        <div class="mt-8 flex flex-wrap gap-4">
            <a href="{{ route('products.index', app()->getLocale()) }}"
               class="px-6 py-3 rounded-xl bg-primary text-white font-medium hover:bg-primary/90 transition-colors">
                {{ __('app.products.all') }}
            </a>
            <a href="{{ route('learn.index', app()->getLocale()) }}"
               class="px-6 py-3 rounded-xl border border-border-dark text-gray-300 font-medium hover:border-primary hover:text-white transition-colors">
                {{ __('app.learn.all') }}
            </a>
        </div>

        {{-- Stats --}}
        @if($statsProducts > 0 || $statsProjects > 0)
        <div class="mt-14 flex flex-wrap gap-10">
            @if($statsProducts > 0)
            <div>
                <p class="text-3xl font-bold text-white">{{ $statsProducts }}+</p>
                <p class="text-sm text-gray-500 mt-0.5">{{ app()->getLocale() === 'es' ? 'Productos' : 'Products' }}</p>
            </div>
            @endif
            @if($statsProjects > 0)
            <div>
                <p class="text-3xl font-bold text-white">{{ $statsProjects }}+</p>
                <p class="text-sm text-gray-500 mt-0.5">{{ app()->getLocale() === 'es' ? 'Proyectos' : 'Projects' }}</p>
            </div>
            @endif
            <div>
                <p class="text-3xl font-bold text-white">ESP32</p>
                <p class="text-sm text-gray-500 mt-0.5">{{ app()->getLocale() === 'es' ? 'Plataforma principal' : 'Core platform' }}</p>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- SERVICIOS (mini-cards) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('services.index', app()->getLocale()) }}"
           class="card p-5 text-center hover:border-primary/40 hover:-translate-y-1 transition-all duration-200 group">
            <div class="text-3xl mb-3">⚡</div>
            <h3 class="text-sm font-medium text-white group-hover:text-primary transition-colors">{{ __('app.services.electronic.title') }}</h3>
            <p class="text-xs text-gray-500 mt-1 hidden sm:block">IoT · PCBs · Firmware</p>
        </a>
        <a href="{{ route('services.index', app()->getLocale()) }}"
           class="card p-5 text-center hover:border-primary/40 hover:-translate-y-1 transition-all duration-200 group">
            <div class="text-3xl mb-3">🖨️</div>
            <h3 class="text-sm font-medium text-white group-hover:text-primary transition-colors">{{ __('app.services.mechanical.title') }}</h3>
            <p class="text-xs text-gray-500 mt-1 hidden sm:block">CAD · 3D · Prototipos</p>
        </a>
        <a href="{{ route('services.index', app()->getLocale()) }}"
           class="card p-5 text-center hover:border-primary/40 hover:-translate-y-1 transition-all duration-200 group">
            <div class="text-3xl mb-3">💻</div>
            <h3 class="text-sm font-medium text-white group-hover:text-primary transition-colors">{{ __('app.services.software.title') }}</h3>
            <p class="text-xs text-gray-500 mt-1 hidden sm:block">Web · APIs · SaaS</p>
        </a>
        <a href="{{ route('products.index', app()->getLocale()) }}"
           class="card p-5 text-center hover:border-accent/40 hover:-translate-y-1 transition-all duration-200 group">
            <div class="text-3xl mb-3">🔧</div>
            <h3 class="text-sm font-medium text-white group-hover:text-accent transition-colors">{{ __('app.services.diy.title') }}</h3>
            <p class="text-xs text-gray-500 mt-1 hidden sm:block">Arduino · ESP32 · NFC</p>
        </a>
    </div>
</section>

{{-- PRODUCTOS DESTACADOS --}}
@if($featuredProducts->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 border-t border-border-dark">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white">{{ __('app.products.featured') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ app()->getLocale() === 'es' ? 'Módulos electrónicos listos para usar' : 'Ready-to-use electronic modules' }}</p>
        </div>
        <a href="{{ route('products.index', app()->getLocale()) }}"
           class="text-sm text-primary hover:text-primary/80">{{ __('app.common.all') }} →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredProducts as $product)
            @include('components.cards.product', ['product' => $product])
        @endforeach
    </div>
</section>
@endif

{{-- LEARN: MÓDULOS DOCUMENTADOS --}}
@if($featuredModules->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 border-t border-border-dark">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white">{{ __('app.learn.all') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ app()->getLocale() === 'es' ? 'Guías, código y esquemáticos incluidos' : 'Guides, code and schematics included' }}</p>
        </div>
        <a href="{{ route('learn.index', app()->getLocale()) }}"
           class="text-sm text-primary hover:text-primary/80">{{ __('app.common.all') }} →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($featuredModules as $product)
        <a href="{{ route('products.docs', [app()->getLocale(), $product->slug]) }}"
           class="card-hover block overflow-hidden rounded-2xl">
            @if($product->getFirstMediaUrl('main'))
                <div class="aspect-video overflow-hidden rounded-t-2xl bg-white flex items-center justify-center p-3">
                    <img src="{{ $product->getFirstMediaUrl('main') }}" alt="{{ $product->title }}"
                         class="w-full h-full" style="object-fit:contain;" />
                </div>
            @else
                <div class="aspect-video bg-card-dark rounded-t-2xl flex items-center justify-center">
                    <span class="text-4xl">📖</span>
                </div>
            @endif
            <div class="p-4 bg-card-dark border border-t-0 border-border-dark rounded-b-2xl">
                <h3 class="font-medium text-white hover:text-primary transition-colors">{{ $product->title }}</h3>
                <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ $product->short_description }}</p>
                <span class="inline-block mt-3 text-xs text-accent font-medium">{{ __('app.products.docs') }} →</span>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

{{-- PORTFOLIO --}}
@if($featuredProjects->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 border-t border-border-dark">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white">{{ __('app.portfolio.all') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ app()->getLocale() === 'es' ? 'Proyectos realizados para clientes y makers' : 'Projects built for clients and makers' }}</p>
        </div>
        <a href="{{ route('portfolio.index', app()->getLocale()) }}"
           class="text-sm text-primary hover:text-primary/80">{{ __('app.common.all') }} →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        @foreach($featuredProjects as $project)
            @include('components.cards.portfolio', ['project' => $project])
        @endforeach
    </div>
</section>
@endif

{{-- BLOG --}}
@if($latestPosts->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 border-t border-border-dark">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white">{{ __('app.blog.read_more') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ app()->getLocale() === 'es' ? 'Tutoriales, proyectos y novedades' : 'Tutorials, projects and news' }}</p>
        </div>
        <a href="{{ route('blog.index', app()->getLocale()) }}"
           class="text-sm text-primary hover:text-primary/80">{{ __('app.common.all') }} →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        @foreach($latestPosts as $post)
            @include('components.cards.post', ['post' => $post])
        @endforeach
    </div>
</section>
@endif

{{-- CTA FINAL --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="rounded-2xl border border-primary/20 p-12 text-center relative overflow-hidden"
         style="background: linear-gradient(135deg, rgba(107,70,193,0.15) 0%, rgba(6,214,160,0.05) 100%);">
        <div aria-hidden="true" style="position:absolute;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(107,70,193,0.15) 0%,transparent 70%);top:-100px;right:-100px;pointer-events:none;"></div>
        <h2 class="text-3xl font-bold text-white mb-3">{{ __('app.services.cta.title') }}</h2>
        <p class="text-gray-400 max-w-lg mx-auto mb-8">{{ __('app.services.cta.desc') }}</p>
        <a href="{{ route('contact.index', app()->getLocale()) }}"
           class="inline-flex items-center px-8 py-3 rounded-xl bg-primary text-white font-medium hover:bg-primary/90 transition-colors">
            {{ __('app.services.cta.btn') }}
        </a>
    </div>
</section>

@endsection
