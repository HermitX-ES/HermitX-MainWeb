@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- BREADCRUMB --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('portfolio.index', app()->getLocale()) }}" class="hover:text-white transition-colors">
            {{ __('app.portfolio.all') }}
        </a>
        <span>/</span>
        <span class="text-gray-300">{{ $project->title }}</span>
    </nav>

    {{-- HERO --}}
    @if($project->getFirstMediaUrl('cover'))
        <div class="rounded-2xl overflow-hidden aspect-video bg-cover bg-center mb-12"
             style="background-image: url('{{ $project->getFirstMediaUrl('cover') }}')">
        </div>
    @else
        <div class="rounded-2xl bg-card-dark border border-border-dark aspect-video flex items-center justify-center mb-12">
            <span class="text-8xl">🛠️</span>
        </div>
    @endif

    <div class="lg:grid lg:grid-cols-[1fr_300px] lg:gap-12">

        {{-- DESCRIPCIÓN --}}
        <div>
            <h1 class="text-3xl lg:text-4xl font-bold text-white mb-6">{{ $project->title }}</h1>
            <div class="prose prose-invert max-w-none text-gray-300">
                {!! $project->description !!}
            </div>

            {{-- GALERÍA --}}
            @if($project->getMedia('gallery')->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-10">
                    @foreach($project->getMedia('gallery') as $image)
                        <img src="{{ $image->getUrl() }}"
                             alt="{{ $project->title }}"
                             class="rounded-xl object-cover aspect-video"/>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- SIDEBAR: DETALLES --}}
        <aside class="mt-10 lg:mt-0">
            <div class="card space-y-6">

                {{-- Cliente --}}
                @if($project->show_client && $project->client)
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">{{ __('app.portfolio.client') }}</p>
                        <p class="text-white font-medium">{{ $project->client }}</p>
                    </div>
                @endif

                {{-- Fecha --}}
                @if($project->project_date)
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Fecha</p>
                        <p class="text-white">{{ $project->project_date->format('M Y') }}</p>
                    </div>
                @endif

                {{-- Servicios --}}
                @if(!empty($project->services))
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">{{ __('app.portfolio.services') }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($project->services as $service)
                                <span class="badge-gray">{{ $service }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Tags --}}
                @if(!empty($project->tags))
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">Tags</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($project->tags as $tag)
                                <span class="badge-primary">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Enlace externo --}}
                @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" rel="noopener"
                       class="btn-primary w-full text-center block">
                        {{ __('app.portfolio.view') }} →
                    </a>
                @endif

            </div>
        </aside>
    </div>

</div>
@endsection
