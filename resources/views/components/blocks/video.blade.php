{{-- resources/views/components/blocks/video.blade.php --}}
@php
    // Convierte URLs de YouTube/Vimeo a embed
    $embed = $url;
    if (str_contains($url, 'youtube.com/watch')) {
        parse_str(parse_url($url, PHP_URL_QUERY), $params);
        $embed = 'https://www.youtube.com/embed/' . ($params['v'] ?? '');
    } elseif (str_contains($url, 'youtu.be/')) {
        $embed = 'https://www.youtube.com/embed/' . basename(parse_url($url, PHP_URL_PATH));
    }
@endphp
<div class="aspect-video rounded-xl overflow-hidden">
    <iframe src="{{ $embed }}" title="{{ $title ?? __('Vídeo') }}" loading="lazy"
            class="w-full h-full" allowfullscreen
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
    </iframe>
</div>
