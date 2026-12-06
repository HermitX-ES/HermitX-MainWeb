{{-- resources/views/components/blocks/download.blade.php --}}
@php
    $url  = $meta['url'] ?? '#';
    $size = $meta['size'] ?? null;
    $icons = ['schematics' => '📐', 'models3d' => '🧊', 'libraries' => '📚', 'firmware' => '💾'];
    $type = $meta['type'] ?? 'file';
    $icon = $icons[$type] ?? '📦';
@endphp
<a href="{{ $url }}" download
   class="flex items-center gap-4 p-4 rounded-xl border border-border-dark bg-card-dark hover:border-primary/40 transition-colors group">
    <span class="text-2xl">{{ $icon }}</span>
    <div class="flex-1 min-w-0">
        <p class="font-medium text-white group-hover:text-primary transition-colors truncate">{{ $label }}</p>
        @if($size)
            <p class="text-xs text-gray-400">{{ $size }}</p>
        @endif
    </div>
    <span class="text-gray-400 group-hover:text-primary transition-colors">↓</span>
</a>
