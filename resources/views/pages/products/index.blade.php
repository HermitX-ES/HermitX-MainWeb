@extends('layouts.app')

@section('title', __('app.products.all'))

@section('content')

{{-- HEADER --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
    <h1 class="section-title text-4xl mb-2">{{ __('app.products.all') }}</h1>
    <p class="text-gray-400">{{ __('app.footer.tagline') }}</p>
</section>

{{-- FILTROS POR CATEGORÍA --}}
@if($categories->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('products.index', app()->getLocale()) }}"
           class="badge {{ !$current ? 'badge-primary' : 'badge-gray' }}">
            {{ __('app.common.all') }}
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('products.index', app()->getLocale()) }}?category={{ $cat->slug }}"
               class="badge {{ $current === $cat->slug ? 'badge-primary' : 'badge-gray' }}">
                @if($cat->icon) {{ $cat->icon }} @endif
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- GRID DE PRODUCTOS --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    @if($products->isEmpty())
        <div class="text-center py-24 text-gray-500">
            {{ __('app.common.no_results') }}
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
                @include('components.cards.product', ['product' => $product])
            @endforeach
        </div>

        {{-- PAGINACIÓN --}}
        @if($products->hasPages())
            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    @endif
</section>

@endsection
