@extends('layouts.app')

@section('title', __('app.nav.services'))

@section('content')

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12 text-center">
    <h1 class="text-4xl font-bold text-white mb-4">{{ __('app.nav.services') }}</h1>
    <p class="text-gray-400 max-w-xl mx-auto">{{ __('app.services.tagline') }}</p>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        @foreach(['electronic','mechanical','software','diy','production'] as $service)
        <div class="card !p-8 text-center space-y-4 hover:border-primary/40 transition-colors">
            <span class="text-3xl block">
                @switch($service)
                    @case('electronic') ⚡ @break
                    @case('mechanical') 🧊 @break
                    @case('software')   💻 @break
                    @case('diy')        📦 @break
                    @case('production') 🚀 @break
                @endswitch
            </span>
            <h2 class="font-bold text-white">{{ __('app.services.' . $service . '.title') }}</h2>
            <p class="text-gray-400 text-sm leading-relaxed">{{ __('app.services.' . $service . '.desc') }}</p>
        </div>
        @endforeach

        <div class="card !p-8 text-center space-y-4 border-primary/30 bg-primary/5 hover:border-primary/60 transition-colors">
            <span class="text-3xl block">💬</span>
            <h2 class="font-bold text-white">{{ __('app.services.cta.title') }}</h2>
            <p class="text-gray-400 text-sm leading-relaxed">{{ __('app.services.cta.desc') }}</p>
            <a href="{{ route('contact.index', app()->getLocale()) }}" class="btn-primary inline-block text-sm mt-2">
                {{ __('app.services.cta.btn') }}
            </a>
        </div>

    </div>
</section>

@endsection
