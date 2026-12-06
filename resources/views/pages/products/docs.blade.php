@extends('layouts.app')

@section('title', $product->title . ' — ' . __('app.products.docs'))

@push('styles')
<style>
.shiki { border-radius: 0.75rem; padding: 1.25rem; font-size: 0.875rem; line-height: 1.7; overflow-x: auto; position: relative; }
.copy-btn { position: absolute; top: 0.75rem; right: 0.75rem; background: rgba(255,255,255,0.1); border: none; color: #fff; padding: 0.25rem 0.6rem; border-radius: 0.4rem; font-size: 0.75rem; cursor: pointer; transition: background 0.2s; }
.copy-btn:hover { background: rgba(255,255,255,0.2); }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">

    {{-- BREADCRUMB --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('learn.index', app()->getLocale()) }}" class="hover:text-white transition-colors">
            {{ __('app.nav.learn') }}
        </a>
        <span>/</span>
        <a href="{{ route('products.show', [app()->getLocale(), $product->slug]) }}" class="hover:text-white transition-colors">
            {{ $product->title }}
        </a>
        <span>/</span>
        <span class="text-gray-300">{{ __('app.products.docs') }}</span>
    </nav>

    <div class="lg:grid lg:grid-cols-[260px_1fr] lg:gap-12">

        {{-- SIDEBAR --}}
        <aside class="hidden lg:block sticky top-24 self-start">
            <div class="flex items-center gap-3 mb-6">
                @if($product->getFirstMediaUrl('main'))
                    <img src="{{ $product->getFirstMediaUrl('main') }}"
                         alt="{{ $product->title }}"
                         class="w-12 h-12 shrink-0 rounded-xl bg-white object-contain"/>
                @endif
                <div>
                    <p class="font-medium text-sm text-white">{{ $product->title }}</p>
                    @if($product->sku)
                        <p class="text-xs text-gray-400">{{ $product->sku }}</p>
                    @endif
                </div>
            </div>

            {{-- Índice --}}
            <nav class="border-l-2 border-border-dark pl-3 space-y-1">
                @if($product->slug === 'cardreader')
                    <a href="#first-test" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-400 hover:text-white hover:bg-card-dark transition-colors">
                        {{ __('cardreader.first_test') }}
                    </a>
                @endif
                @foreach($sections as $section)
                    <a href="#section-{{ $section['id'] }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-400 hover:text-white hover:bg-card-dark transition-colors section-link"
                       data-section="{{ $section['id'] }}">
                        <span class="text-base">
                            @switch($section['type'])
                                @case('overview')   💡 @break
                                @case('assembly')   ⚙️ @break
                                @case('code')       💻 @break
                                @case('downloads')  📦 @break
                                @case('projects')   🚀 @break
                                @case('faq')        ❓ @break
                                @case('changelog')  📋 @break
                                @default            📄
                            @endswitch
                        </span>
                        {{ $section['title'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Botones compra --}}
            @if($purchaseLinks->isNotEmpty())
                <div class="mt-8 space-y-2">
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-3">
                        {{ __('app.products.buy') }}
                    </p>
                    @foreach($purchaseLinks as $link)
                        <a href="{{ $link->url }}" target="_blank" rel="noopener"
                           class="flex items-center justify-between w-full px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary-hover transition-colors">
                            {{ $link->getDisplayLabel() }}
                            @if($link->price_override)
                                <span class="text-xs opacity-75">{{ number_format($link->price_override, 2) }}€</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Enlace a ficha del producto --}}
            <div class="mt-4">
                <a href="{{ route('products.show', [app()->getLocale(), $product->slug]) }}"
                   class="text-sm text-gray-500 hover:text-primary transition-colors">
                    ← {{ __('app.products.back_to_product') }}
                </a>
            </div>
        </aside>

        {{-- CONTENIDO --}}
        <div class="min-w-0 w-full space-y-12">

            {{-- Hero --}}
            <section>
                @if($mainImage = $product->getFirstMediaUrl('main'))
                    <img src="{{ $mainImage }}" alt="{{ $product->title }}"
                         class="mb-6 h-auto w-full max-h-[28rem] rounded-2xl bg-white object-contain">
                @endif
                <h1 class="text-3xl md:text-4xl font-bold text-white">
                    {{ $product->title }} — {{ __('app.products.docs') }}
                </h1>
                @if($product->short_description)
                    <p class="mt-2 text-gray-300 max-w-xl">{{ $product->short_description }}</p>
                @endif

                {{-- Botones compra mobile --}}
                @if($purchaseLinks->isNotEmpty())
                    <div class="flex flex-wrap gap-3 mt-4 lg:hidden">
                        @foreach($purchaseLinks as $link)
                            <a href="{{ $link->url }}" target="_blank" rel="noopener"
                               class="btn-primary text-sm">
                                {{ $link->getDisplayLabel() }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            @if($product->slug === 'cardreader')
                <section id="first-test" class="card scroll-mt-24">
                    <h2 class="section-title mb-4">{{ __('cardreader.first_test') }}</h2>
                    <ol class="list-decimal pl-5 space-y-2 text-gray-300">
                        <li>{{ __('cardreader.test_card') }}</li>
                        <li>{{ __('cardreader.test_audio', ['filename' => 'success.mp3']) }}</li>
                    </ol>
                    <h3 class="font-semibold text-white mt-6 mb-2">{{ __('cardreader.troubleshooting') }}</h3>
                    <p class="text-gray-300">{{ __('cardreader.troubleshooting_audio', ['filename' => 'success.mp3']) }}</p>
                </section>
            @endif

            {{-- GALERÍA --}}
            @if($product->getMedia('gallery')->isNotEmpty())
                @php
                    $galleryImages = $product->getMedia('gallery')->map(fn($media) => [
                        'src'   => $media->getUrl(),
                        'thumb' => $media->hasGeneratedConversion('thumb') ? $media->getUrl('thumb') : $media->getUrl(),
                        'alt'   => $product->title,
                    ])->toArray();
                @endphp
                <section>
                    <x-ui.image-carousel :images="$galleryImages" aspect-ratio="video" image-bg="white" />
                </section>
            @endif

            {{-- Descripción --}}
            @if($product->description)
                <section class="card prose prose-invert max-w-none">
                    {!! $product->description !!}
                </section>
            @endif

            {{-- Secciones y bloques --}}
            @foreach($product->docSections as $section)
                <section id="section-{{ $section->id }}" class="scroll-mt-24">
                    <h2 class="text-2xl font-bold mb-4">{{ $section->title }}</h2>
                    @if($section->description)
                        <p class="text-gray-400 mb-6">{{ $section->description }}</p>
                    @endif

                    <div class="space-y-6">
                        @foreach($section->blocks as $block)
                            @if($block->type === 'code')
                                <div class="relative">
                                    {!! $block->render() !!}
                                    @php
                                        $raw = json_decode($block->getRawOriginal('content'), true);
                                        $code = $raw['code'] ?? '';
                                    @endphp
                                    <button class="copy-btn" data-code="{{ e($code) }}">
                                        {{ __('app.common.copy_code') }}
                                    </button>
                                </div>
                            @else
                                {!! $block->render() !!}
                            @endif
                        @endforeach
                    </div>
                </section>
            @endforeach

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        navigator.clipboard.writeText(btn.dataset.code).then(() => {
            const orig = btn.textContent;
            btn.textContent = '{{ __("app.common.copied") }}';
            setTimeout(() => btn.textContent = orig, 2000);
        });
    });
});

const links = document.querySelectorAll('.section-link');
const sections = document.querySelectorAll('section[id^="section-"]');
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            links.forEach(l => l.classList.remove('text-primary', 'bg-card-dark'));
            const active = document.querySelector(`.section-link[data-section="${entry.target.id.replace('section-','')}"]`);
            if (active) active.classList.add('text-primary', 'bg-card-dark');
        }
    });
}, { rootMargin: '-20% 0px -70% 0px' });

sections.forEach(s => observer.observe(s));
</script>
@endpush
