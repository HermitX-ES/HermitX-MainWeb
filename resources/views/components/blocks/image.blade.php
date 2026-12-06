@if($url)
<figure class="rounded-xl overflow-hidden">
    <img src="{{ $url }}" alt="{{ $caption ?? '' }}"
         class="w-full object-cover rounded-xl"/>
    @if($caption)
        <figcaption class="text-xs text-gray-500 text-center mt-2">{{ $caption }}</figcaption>
    @endif
</figure>
@endif