@extends('layouts.app')

@section('title', $product->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- BREADCRUMB --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('products.index', app()->getLocale()) }}" class="hover:text-white transition-colors">
            {{ __('app.products.all') }}
        </a>
        <span>/</span>
        <span class="text-gray-300">{{ $product->title }}</span>
    </nav>

    <div class="lg:grid lg:grid-cols-2 lg:gap-12 mb-16">

        {{-- CARRUSEL DE IMÁGENES --}}
        <div class="mb-8 lg:mb-0">
            @php
                $carouselImages = [];
                if ($product->getFirstMediaUrl('main')) {
                    $carouselImages[] = [
                        'src'   => $product->getFirstMediaUrl('main'),
                        'thumb' => $product->getFirstMediaUrl('main'),
                        'alt'   => $product->title,
                    ];
                }
                foreach ($product->getMedia('gallery') as $media) {
                    $carouselImages[] = [
                        'src'   => $media->getUrl(),
                        'thumb' => $media->hasGeneratedConversion('thumb') ? $media->getUrl('thumb') : $media->getUrl(),
                        'alt'   => $product->title,
                    ];
                }
            @endphp

            @if(count($carouselImages) > 0)
                <x-ui.image-carousel :images="$carouselImages" aspect-ratio="square" image-bg="white" />
            @else
                <div class="w-full rounded-2xl bg-card-dark border border-border-dark aspect-square flex items-center justify-center">
                    <span class="text-8xl">📦</span>
                </div>
            @endif
        </div>

        {{-- INFO PRODUCTO --}}
        <div>
            {{-- Categoría --}}
            @if($product->category)
                <span class="badge-primary mb-4 inline-block">{{ $product->category->name }}</span>
            @endif

            <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4">{{ $product->title }}</h1>

            <p class="text-gray-400 mb-6">{{ $product->short_description }}</p>

            @if($product->slug === 'cardreader')
                <p class="text-gray-300 mb-6">{{ __('cardreader.use_case') }}</p>
                <section class="mb-6">
                    <h2 class="font-semibold text-white mb-2">{{ __('cardreader.variants') }}</h2>
                    <ul class="list-disc pl-5 text-sm text-gray-300">
                        <li>{{ __('cardreader.without_psram') }}</li>
                        <li>{{ __('cardreader.with_psram') }}</li>
                    </ul>
                    <p class="mt-2 text-sm text-gray-400">{{ __('cardreader.variant_details') }}</p>
                </section>
                <section class="mb-6">
                    <h2 class="font-semibold text-white mb-2">{{ __('cardreader.extras') }}</h2>
                    <p class="text-sm text-gray-400">{{ __('cardreader.extras_details') }}</p>
                </section>
            @endif

            {{-- Precio --}}
            @if($product->price)
                <p class="text-3xl font-bold text-accent mb-6">
                    {{ number_format($product->price, 2) }} {{ $product->currency }}
                </p>
            @endif

            {{-- Botones de compra --}}
            @if($purchaseLinks->isNotEmpty())
                <div class="space-y-3 mb-8">
                    @foreach($purchaseLinks as $link)
                        <a href="{{ $link->url }}" target="_blank" rel="noopener"
                           class="flex items-center justify-between gap-3 w-full px-5 py-3 rounded-xl bg-primary text-white font-medium hover:bg-primary-hover transition-colors">
                            <span>
                                <span class="block font-semibold">{{ __('app.products.buy_on', ['store' => $link::STORES[$link->store] ?? ucfirst($link->store)]) }}</span>
                                @if($link->label)
                                    <span class="block text-sm">{{ $link->label }}</span>
                                @endif
                            </span>
                            @if($link->price_override !== null)
                                <span class="shrink-0 text-sm">{{ number_format($link->price_override, 2, app()->getLocale() === 'es' ? ',' : '.', '') }} €</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Enlace a documentación --}}
@if($product->hasDocs())
    <a href="{{ route('products.docs', [app()->getLocale(), $product->slug]) }}"
       class="flex items-center justify-between w-full px-5 py-3 rounded-xl border border-primary text-primary text-sm font-medium hover:bg-primary hover:text-white transition-colors text-center justify-center mt-2">
        📖 {{ __('app.products.docs') }}
    </a>
@endif

            {{-- SKU --}}
            @if($product->sku)
                <p class="text-xs text-gray-500 mt-6">SKU: {{ $product->sku }}</p>
            @endif
        </div>
    </div>

    {{-- SECCIONES DEL PRODUCTO --}}
    @if($product->sections->isNotEmpty())
        <div class="divider mb-12"></div>
        <div class="space-y-12">
            @foreach($product->sections as $section)
                <section>
                    <h2 class="text-2xl font-bold text-white mb-4">{{ $section->title }}</h2>
                    @if($section->type === 'video')
                        @include('components.blocks.video', ['url' => $section->content, 'title' => $section->title])
                    @else
                        <div class="card prose prose-invert max-w-none">
                            {!! $section->content !!}
                        </div>
                    @endif
                </section>
            @endforeach
        </div>
    @endif

</div>
@endsection
