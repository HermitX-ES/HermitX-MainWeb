@extends('layouts.app')

@section('title', __('app.nav.about') ?? 'Sobre nosotros')

@section('content')

{{-- HERO --}}
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12 text-center">
    <h1 class="text-4xl font-bold text-white mb-4">HermitX</h1>
    <p class="text-gray-400 max-w-2xl mx-auto text-lg leading-relaxed">
        {{ __('app.footer.tagline') }}
    </p>
</section>

{{-- HISTORIA --}}
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="card !p-10 space-y-8">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-white">¿Quiénes somos?</h2>
                <p class="text-gray-400 leading-relaxed">HermitX es una empresa de ingeniería electrónica y software fundada en Galicia, España. Nos especializamos en el diseño de módulos electrónicos DIY, soluciones IoT y desarrollo de software a medida.</p>
                <p class="text-gray-400 leading-relaxed">Creemos en la tecnología de alta calidad y accesible que ayuda tanto a empresas como a creadores a dar vida a sus proyectos.</p>
            </div>
            <div class="flex justify-center">
                <div class="w-40 h-40 rounded-2xl bg-primary/10 border border-primary/20 flex items-center justify-center">
                    <span class="text-7xl">⚡</span>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        {{-- VALORES --}}
        <div>
            <h2 class="text-2xl font-bold text-white mb-6 text-center">Nuestros valores</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-bg-dark rounded-xl p-5 text-center space-y-2 border border-border-dark">
                    <span class="text-2xl block">🎯</span>
                    <h3 class="font-bold text-white text-sm">Calidad</h3>
                    <p class="text-gray-500 text-xs leading-relaxed">Cada producto y servicio está diseñado con atención al detalle y estándares profesionales.</p>
                </div>
                <div class="bg-bg-dark rounded-xl p-5 text-center space-y-2 border border-border-dark">
                    <span class="text-2xl block">🔓</span>
                    <h3 class="font-bold text-white text-sm">Open Source</h3>
                    <p class="text-gray-500 text-xs leading-relaxed">Creemos en compartir conocimiento. Documentación completa y código abierto siempre que es posible.</p>
                </div>
                <div class="bg-bg-dark rounded-xl p-5 text-center space-y-2 border border-border-dark">
                    <span class="text-2xl block">🤝</span>
                    <h3 class="font-bold text-white text-sm">Comunidad</h3>
                    <p class="text-gray-500 text-xs leading-relaxed">Apoyamos a makers, estudiantes y empresas con soporte técnico y recursos educativos.</p>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        {{-- DATOS --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
            <div>
                <p class="text-3xl font-bold text-primary">2025</p>
                <p class="text-xs text-gray-500 mt-1">Año de fundación</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-accent">DIY</p>
                <p class="text-xs text-gray-500 mt-1">Módulos propios</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-secondary">ESP32</p>
                <p class="text-xs text-gray-500 mt-1">Plataforma principal</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-primary">🇪🇸</p>
                <p class="text-xs text-gray-500 mt-1">Hecho en Galicia</p>
            </div>
        </div>

        <div class="divider"></div>

        {{-- CTA --}}
        <div class="text-center space-y-4">
            <h2 class="text-xl font-bold text-white">¿Hablamos?</h2>
            <p class="text-gray-400 text-sm">Estamos en A Coruña, Galicia. Escríbenos sin compromiso.</p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('contact.index', app()->getLocale()) }}" class="btn-primary">
                    Contactar →
                </a>
                <a href="{{ route('portfolio.index', app()->getLocale()) }}" class="btn-outline">
                    Ver portfolio
                </a>
            </div>
        </div>

    </div>
</section>

@endsection
