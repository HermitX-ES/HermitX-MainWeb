@extends('layouts.app')

@push('scripts')
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endpush

@section('title', __('app.contact.title'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <h1 class="section-title text-4xl mb-2">{{ __('app.contact.title') }}</h1>
    <p class="text-gray-400 mb-10">{{ __('app.footer.tagline') }}</p>

    {{-- MENSAJE DE ÉXITO --}}
    @if(session('success'))
        <div class="alert-tip mb-8">
            <span class="text-xl">✓</span>
            <p class="text-gray-200">{{ session('success') }}</p>
        </div>
    @endif

    <div class="lg:grid lg:grid-cols-[1fr_300px] lg:gap-12">

        {{-- FORMULARIO --}}
        <div class="card">
            <form action="{{ route('contact.send', app()->getLocale()) }}" method="POST" class="space-y-6">
                @csrf
                {{-- Honeypot: los bots lo rellenan, los humanos no --}}
                <div style="display:none!important" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off" value=""/>
                </div>

                {{-- Tipo de consulta --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Tipo de consulta
                    </label>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['general', 'quote', 'support'] as $type)
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="{{ $type }}"
                                       class="sr-only peer"
                                       {{ old('type', 'general') === $type ? 'checked' : '' }}>
                                <span class="badge badge-gray peer-checked:badge-primary transition-colors">
                                    {{ __('app.contact.type.' . $type) }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Nombre --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        {{ __('app.contact.name') }} *
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="input @error('name') border-red-500 @enderror"/>
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        {{ __('app.contact.email') }} *
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="input @error('email') border-red-500 @enderror"/>
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Asunto --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        {{ __('app.contact.subject') }}
                    </label>
                    <input type="text" name="subject" value="{{ old('subject') }}" class="input"/>
                </div>

                {{-- Mensaje --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        {{ __('app.contact.message') }} *
                    </label>
                    <textarea name="message" rows="6"
                              class="input resize-none @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Cloudflare Turnstile CAPTCHA --}}
                <div class="cf-turnstile"
                     data-sitekey="{{ env('TURNSTILE_SITE_KEY') }}"
                     data-theme="dark"></div>
                @error('cf-turnstile-response')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-primary w-full">
                    {{ __('app.contact.send') }}
                </button>
            </form>
        </div>

        {{-- SIDEBAR: INFO CONTACTO --}}
        <aside class="mt-8 lg:mt-0 space-y-6">
            <div class="card">
                <h3 class="font-medium text-white mb-4">HermitX SLU</h3>
                <div class="space-y-3 text-sm text-gray-400">
                    <p>📍 Rúa Cruxa 10<br>O Milladoiro, 15895<br>A Coruña, España</p>
                    <p>✉️ <a href="mailto:info@hermitx.es" class="text-primary hover:underline">info@hermitx.es</a></p>
                </div>
            </div>

            <div class="card">
                <h3 class="font-medium text-white mb-3">Tiendas</h3>
                <div class="space-y-2 text-sm">
                    <a href="https://amazon.es" target="_blank" rel="noopener"
                       class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors">
                        🛒 Amazon.es
                    </a>
                    <a href="https://lectronz.com" target="_blank" rel="noopener"
                       class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors">
                        🔌 Lectronz
                    </a>
                </div>
            </div>
        </aside>

    </div>
</div>
@endsection
