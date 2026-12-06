@props([
    'images'      => [],
    'aspectRatio' => 'square',
    'imageBg'     => 'dark',
    'id'          => 'carousel-' . uniqid(),
])

@if(count($images) > 0)
<div id="{{ $id }}" data-carousel class="w-full" tabindex="0" style="outline:none">

    {{-- Imagen principal --}}
    <div class="relative rounded-2xl overflow-hidden {{ $imageBg === 'white' ? 'bg-white p-4' : 'bg-card-dark' }}">
        <img id="{{ $id }}-img"
             src="{{ $images[0]['src'] }}"
             alt="{{ $images[0]['alt'] ?? '' }}"
             class="w-full {{ $aspectRatio === 'video' ? 'aspect-video' : 'aspect-square' }} transition-opacity duration-200"
             style="object-fit: contain;" />

        @if(count($images) > 1)
            {{-- Botón anterior --}}
            <button class="carousel-prev w-9 h-9 rounded-full text-white flex items-center justify-center transition-colors hover:bg-primary"
                    style="position:absolute; left:0.75rem; top:50%; transform:translateY(-50%); z-index:10; background:rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.2);"
                    aria-label="Imagen anterior">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            {{-- Botón siguiente --}}
            <button class="carousel-next w-9 h-9 rounded-full text-white flex items-center justify-center transition-colors hover:bg-primary"
                    style="position:absolute; right:0.75rem; top:50%; transform:translateY(-50%); z-index:10; background:rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.2);"
                    aria-label="Imagen siguiente">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            {{-- Contador --}}
            <div class="text-white text-xs px-2 py-1 rounded-full"
                 style="position:absolute; bottom:0.75rem; right:0.75rem; z-index:10; background:rgba(0,0,0,0.5);">
                <span class="carousel-current">1</span> / {{ count($images) }}
            </div>
        @endif
    </div>

    {{-- Miniaturas --}}
    @if(count($images) > 1)
        <div class="flex gap-2 mt-3 overflow-x-auto pb-1">
            @foreach($images as $i => $image)
                <button class="carousel-thumb flex-shrink-0 rounded-xl overflow-hidden
                               border-2 transition-all duration-200
                               {{ $aspectRatio === 'video' ? 'w-24 aspect-video bg-white' : 'w-16 h-16' }}
                               {{ $i === 0 ? 'border-purple-500' : 'border-white/20 opacity-60 hover:opacity-100' }}"
                        data-index="{{ $i }}"
                        data-src="{{ $image['src'] }}"
                        data-alt="{{ $image['alt'] ?? '' }}"
                        data-thumb="{{ $image['thumb'] ?? $image['src'] }}"
                        aria-label="Imagen {{ $i + 1 }}">
                    <img src="{{ $image['thumb'] ?? $image['src'] }}"
                         alt=""
                         class="w-full h-full {{ $aspectRatio === 'video' ? 'object-contain' : 'object-cover' }}" />
                </button>
            @endforeach
        </div>
    @endif

</div>

@once
@push('scripts')
<script>
(function () {
    function initCarousel(root) {
        const mainImg = document.getElementById(root.id + '-img');
        const thumbs  = root.querySelectorAll('.carousel-thumb');
        const prevBtn = root.querySelector('.carousel-prev');
        const nextBtn = root.querySelector('.carousel-next');
        const counter = root.querySelector('.carousel-current');
        let current   = 0;
        const total   = thumbs.length;

        if (!mainImg || total === 0) return;

        function goTo(index) {
            index = ((index % total) + total) % total;

            mainImg.classList.add('opacity-0');
            setTimeout(function () {
                mainImg.src = thumbs[index].dataset.src;
                mainImg.alt = thumbs[index].dataset.alt || '';
                mainImg.classList.remove('opacity-0');
            }, 200);

            thumbs.forEach(function (t, i) {
                var active = i === index;
                t.classList.toggle('border-purple-500', active);
                t.classList.toggle('border-white/20',   !active);
                t.classList.toggle('opacity-60',        !active);
                if (active) t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            });

            if (counter) counter.textContent = index + 1;
            current = index;
        }

        thumbs.forEach(function (t) {
            t.addEventListener('click', function () { goTo(parseInt(t.dataset.index, 10)); });
        });

        if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); });

        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo(current - 1); }
            if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current + 1); }
        });
    }

    document.querySelectorAll('[data-carousel]').forEach(initCarousel);
})();
</script>
@endpush
@endonce
@endif
