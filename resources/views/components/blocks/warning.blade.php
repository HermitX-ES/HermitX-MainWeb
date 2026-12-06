{{-- resources/views/components/blocks/warning.blade.php --}}
@php
    $icons = ['tip' => '💡', 'warning' => '⚠️', 'danger' => '🚨', 'info' => 'ℹ️'];
    $icon  = $icons[$level] ?? 'ℹ️';
@endphp
<div class="flex gap-3 p-4 rounded-xl block-warning-{{ $level }}">
    <span class="text-xl flex-shrink-0">{{ $icon }}</span>
    <div class="text-sm text-gray-300">{!! $content !!}</div>
</div>
