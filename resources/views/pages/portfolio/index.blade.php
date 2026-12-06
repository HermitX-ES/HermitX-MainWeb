@extends('layouts.app')

@section('title', __('app.portfolio.all'))

@section('content')

{{-- HEADER --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
    <h1 class="section-title text-4xl mb-2">{{ __('app.portfolio.all') }}</h1>
    <p class="text-gray-400">{{ __('app.footer.tagline') }}</p>
</section>

{{-- GRID --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    @if($projects->isEmpty())
        <div class="text-center py-24 text-gray-500">
            {{ __('app.common.no_results') }}
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                @include('components.cards.portfolio', ['project' => $project])
            @endforeach
        </div>

        @if($projects->hasPages())
            <div class="mt-10">
                {{ $projects->links() }}
            </div>
        @endif
    @endif
</section>

@endsection
