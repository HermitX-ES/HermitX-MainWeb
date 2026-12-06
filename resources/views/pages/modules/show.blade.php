@extends('layouts.app')

@section('title', $module->title)

@push('styles')
{{-- Shiki ya devuelve HTML con clases, solo necesitamos el tema base --}}
<style>
.shiki { border-radius: 0.75rem; padding: 1.25rem; font-size: 0.875rem; line-height: 1.7; overflow-x: auto; position: relative; }
.copy-btn { position: absolute; top: 0.75rem; right: 0.75rem; background: rgba(255,255,255,0.1); border: none; color: #fff; padding: 0.25rem 0.6rem; border-radius: 0.4rem; font-size: 0.75rem; cursor: pointer; transition: background 0.2s; }
.copy-btn:hover { background: rgba(255,255,255,0.2); }
.block-warning-tip     { border-left: 3px solid #06D6A0; background: rgba(6,214,160,0.08); }
.block-warning-warning { border-left: 3px solid #FFD166; background: rgba(255,209,102,0.08); }
.block-warning-danger  { border-left: 3px solid #EF4444; background: rgba(239,68,68,0.08); }
.block-warning-info    { border-left: 3px solid #6B46C1; background: rgba(107,70,193,0.08); }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
    <div class="lg:grid lg:grid-cols-[260px_1fr] lg:gap-12">

        {{-- ── SIDEBAR ─────────────────────────────────────── --}}
        <aside class="hidden lg:block sticky top-24 self-start">
            <div class="flex items-center gap-3 mb-6">
                @if($module->getFirstMediaUrl('cover'))
                    <img src="{{ $module->getFirstMediaUrl('cover') }}" alt="{{ $module->title }}"
                         class="w-12 h-12 rounded-xl object-cover"/>
                @endif
                <div>
                    <p class="font-medium text-sm text-white">{{ $module->title }}</p>
                    @if($module->version)
                        <p class="text-xs text-gray-400">{{ __('app.learn.version') }} {{ $module->version }}</p>
                    @endif
                </div>
            </div>

            {{-- Índice de secciones --}}
            <nav class="border-l-2 border-border-dark pl-3 space-y-1">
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
                                @default            📄
                            @endswitch
                        </span>
                        {{ $section['title'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Botones de compra en sidebar --}}
            @if($purchaseLinks->isNotEmpty())
                <div class="mt-8 space-y-2">
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-3">
                        {{ __('app.learn.buy_module') }}
                    </p>
                    @foreach($purchaseLinks as $link)
                        <a href="{{ $link->url }}" target="_blank" rel="noopener"
                           class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary/90 transition-colors">
                            {{ $link->getDisplayLabel() }}
                            @if($link->price_override)
                                <span class="text-xs opacity-75">{{ number_format($link->price_override, 2) }}€</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </aside>

        {{-- ── CONTENIDO PRINCIPAL ──────────────────────────── --}}
        <div class="w-full space-y-12">

            {{-- Hero del módulo --}}
            <section>
                @if($module->getFirstMediaUrl('cover'))
                    <div class="relative rounded-2xl overflow-hidden min-h-72 bg-cover bg-center mb-6 flex items-end"
                         style="background-image: linear-gradient(0deg, rgba(26,26,46,0.8) 0%, rgba(26,26,46,0) 50%), url('{{ $module->getFirstMediaUrl('cover') }}')">
                        <div class="p-6 md:p-8">
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-primary/20 text-primary">
                                    {{ $module->difficultyLabel() }}
                                </span>
                                @foreach(($module->tags ?? []) as $tag)
                                    <span class="px-2.5 py-1 rounded-full text-xs bg-card-dark text-gray-300">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <h1 class="text-3xl md:text-4xl font-bold text-white">{{ $module->title }}</h1>
                            <p class="mt-2 text-gray-300 max-w-xl">{{ $module->description }}</p>
                        </div>
                    </div>
                @else
                    <h1 class="text-3xl font-bold text-white mb-3">{{ $module->title }}</h1>
                    <p class="text-gray-400">{{ $module->description }}</p>
                @endif

                {{-- Botones compra mobile --}}
                @if($purchaseLinks->isNotEmpty())
                    <div class="flex flex-wrap gap-3 mt-4 lg:hidden">
                        @foreach($purchaseLinks as $link)
                            <a href="{{ $link->url }}" target="_blank" rel="noopener"
                               class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary/90">
                                {{ $link->getDisplayLabel() }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
	    {{-- DESCRIPCIÓN DEL MÓDULO --}}
@if($module->description)
    <section class="card">
        <div class="prose prose-invert max-w-none text-gray-300">
            {!! $module->description !!}
        </div>
    </section>
@endif
            {{-- Secciones y bloques --}}
            @foreach($module->sections as $section)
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
                                    <button class="copy-btn" data-code="{{ e(json_decode($block->getRawOriginal('content'), true)['code'] ?? '') }}">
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
// Copiar código al portapapeles
document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        navigator.clipboard.writeText(btn.dataset.code).then(() => {
            const orig = btn.textContent;
            btn.textContent = '{{ __("common.copied") }}';
            setTimeout(() => btn.textContent = orig, 2000);
        });
    });
});

// Resaltar sección activa en el sidebar al hacer scroll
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
