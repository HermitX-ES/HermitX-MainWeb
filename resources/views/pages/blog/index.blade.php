
@extends('layouts.app')

@section('title', __('app.nav.blog'))

@section('content')

{{-- HEADER --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
    <h1 class="section-title text-4xl mb-2">{{ __('app.nav.blog') }}</h1>
    <p class="text-gray-400">{{ __('app.footer.tagline') }}</p>
</section>

{{-- FILTROS POR CATEGORÍA --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('blog.index', app()->getLocale()) }}"
           class="badge {{ !request('category') ? 'badge-primary' : 'badge-gray' }}">
            {{ __('app.common.all') }}
        </a>
        @foreach(['tutorial', 'news', 'project', 'tip'] as $cat)
            <a href="{{ route('blog.index', app()->getLocale()) }}?category={{ $cat }}"
               class="badge {{ request('category') === $cat ? 'badge-primary' : 'badge-gray' }} hover:opacity-80 transition-opacity">
                {{ __('app.blog.categories.' . $cat) }}
            </a>
        @endforeach
    </div>
</section>

{{-- GRID --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    @if($posts->isEmpty())
        <div class="text-center py-24 text-gray-500">
            {{ __('app.common.no_results') }}
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
                @include('components.cards.post', ['post' => $post])
            @endforeach
        </div>

        @if($posts->hasPages())
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    @endif
</section>

@endsection
