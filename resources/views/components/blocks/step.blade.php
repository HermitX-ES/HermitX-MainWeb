{{-- resources/views/components/blocks/step.blade.php --}}
<div class="flex gap-4 p-6 rounded-2xl border border-border-dark bg-card-dark">
    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-primary/20 text-primary flex items-center justify-center font-bold text-lg">
        {{ $order + 1 }}
    </div>
    <div>
        <h3 class="font-bold text-white text-lg mb-2">{{ $title }}</h3>
        <div class="text-gray-300 prose prose-invert prose-sm max-w-none">{!! $body !!}</div>
    </div>
</div>
