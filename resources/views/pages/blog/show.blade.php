@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- BREADCRUMB --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('blog.index', app()->getLocale()) }}" class="hover:text-white transition-colors">
            {{ __('app.nav.blog') }}
        </a>
        <span>/</span>
        <span class="text-gray-300">{{ $post->title }}</span>
    </nav>

    {{-- CATEGORÍA Y FECHA --}}
    <div class="flex items-center gap-3 mb-6">
        @if($post->category)
            <span class="badge-accent">{{ __('app.blog.categories.' . $post->category) }}</span>
        @endif
        @if($post->published_at)
            <span class="text-sm text-gray-500">{{ $post->published_at->format('d M Y') }}</span>
        @endif
    </div>

    {{-- TÍTULO --}}
    <h1 class="text-3xl lg:text-4xl font-bold text-white mb-6">{{ $post->title }}</h1>

    {{-- EXCERPT --}}
    @if($post->excerpt)
        <p class="text-lg text-gray-400 mb-8 border-l-4 border-primary pl-4">{{ $post->excerpt }}</p>
    @endif

    {{-- IMAGEN --}}
    @if($post->getFirstMediaUrl('cover'))
        <img src="{{ $post->getFirstMediaUrl('cover') }}"
             alt="{{ $post->title }}"
             class="w-full rounded-2xl mb-10 aspect-video object-cover"/>
    @endif

    {{-- CONTENIDO --}}
    @if(!empty($post->blocks))
        <div class="prose prose-invert prose-lg max-w-none
                    prose-headings:text-white
                    prose-a:text-primary prose-a:no-underline hover:prose-a:underline
                    prose-code:text-accent prose-code:bg-card-dark prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded
                    [&_.shiki]:rounded-xl [&_.shiki]:my-0 [&_.shiki]:text-sm [&_.shiki]:leading-relaxed">
            {!! $post->renderBlocks() !!}
        </div>
    @elseif($post->body)
        <div class="prose prose-invert prose-lg max-w-none
                    prose-headings:text-white
                    prose-a:text-primary prose-a:no-underline hover:prose-a:underline
                    prose-code:text-accent prose-code:bg-card-dark prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded
                    prose-pre:bg-card-dark prose-pre:border prose-pre:border-border-dark">
            {!! $post->body !!}
        </div>
    @endif

    {{-- TAGS --}}
    @if(!empty($post->tags))
        <div class="flex flex-wrap gap-2 mt-10 pt-8 border-t border-border-dark">
            @foreach($post->tags as $tag)
                <span class="badge-gray">{{ $tag }}</span>
            @endforeach
        </div>
    @endif

    {{-- POSTS RELACIONADOS --}}
    @if($related->isNotEmpty())
        <div class="mt-16">
            <h2 class="section-title text-2xl mb-6">{{ __('app.common.all') }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($related as $relPost)
                    @include('components.cards.post', ['post' => $relPost])
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
