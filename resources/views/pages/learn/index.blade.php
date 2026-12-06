@extends('layouts.app')

@section('title', __('app.nav.learn'))
@section('meta_description', __('app.learn.intro'))

@section('content')

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
    <h1 class="section-title text-4xl mb-2">{{ __('app.nav.learn') }}</h1>
    <p class="text-gray-400">{{ __('app.learn.intro') }}</p>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <form method="GET">
        <input type="search" name="search" value="{{ request('search') }}"
               aria-label="{{ __('app.common.search') }}"
               placeholder="{{ __('app.common.search') }}..."
               class="input max-w-sm"/>
    </form>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    @if($products->isEmpty())
        <div class="text-center py-24 text-gray-500">{{ __('app.common.no_results') }}</div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                @php($docsUrl = route('products.docs', [app()->getLocale(), $product->slug]))
                @if($product->slug === 'cardreader')
                    <article class="card sm:col-span-2 lg:col-span-3">
                        <div class="grid items-center gap-6 md:grid-cols-2">
                            @if($product->getFirstMediaUrl('main'))
                                <img src="{{ $product->getFirstMediaUrl('main') }}" alt="{{ $product->title }}"
                                     class="w-full aspect-video rounded-xl bg-white object-contain">
                            @endif
                            <div>
                                <h2 class="section-title">{{ $product->title }}</h2>
                                <p class="mt-2 text-gray-400">{{ __('cardreader.learn_intro') }}</p>
                                <a href="{{ $docsUrl }}#first-test" class="btn-primary inline-block mt-4">
                                    {{ __('cardreader.get_started') }}
                                </a>
                                <nav aria-label="{{ __('app.products.docs') }}" class="flex flex-wrap gap-2 mt-4">
                                    @foreach($product->docSections as $section)
                                        <a href="{{ $docsUrl }}#section-{{ $section->id }}" class="btn-outline">
                                            {{ $section->title }}
                                        </a>
                                    @endforeach
                                </nav>
                            </div>
                        </div>
                    </article>
                    @continue
                @endif
                <a href="{{ $docsUrl }}"
                   class="card-hover block overflow-hidden">
                    @if($product->getFirstMediaUrl('main'))
                        <img src="{{ $product->getFirstMediaUrl('main') }}" alt=""
                             class="mb-4 w-full aspect-video rounded-xl bg-white object-contain" loading="lazy">
                    @else
                        <div class="aspect-video bg-gray-800 rounded-xl mb-4 flex items-center justify-center">
                            <span class="text-4xl">📖</span>
                        </div>
                    @endif
                    @if($product->category)
                        <span class="badge-primary mb-2 inline-block">{{ $product->category->name }}</span>
                    @endif
                    <h3 class="font-medium text-white group-hover:text-primary transition-colors">{{ $product->title }}</h3>
                    <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ $product->short_description }}</p>
                </a>
            @endforeach
        </div>
        @if($products->hasPages())
            <div class="mt-10">{{ $products->links() }}</div>
        @endif
    @endif
</section>

@endsection
