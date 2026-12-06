{{-- resources/views/components/cards/product.blade.php --}}
<a href="{{ route('products.show', [app()->getLocale(), $product->slug]) }}"
   class="group block rounded-2xl border border-border-dark bg-card-dark overflow-hidden hover:-translate-y-1 hover:border-primary/40 transition-all duration-200">
    @if($product->getFirstMediaUrl('main'))
        <div class="aspect-square bg-white flex items-center justify-center overflow-hidden p-4">
            <img src="{{ $product->getFirstMediaUrl('main') }}"
                 alt="{{ $product->title }}"
                 class="w-full h-full"
                 style="object-fit: contain;" />
        </div>
    @else
        <div class="aspect-square bg-gray-800 flex items-center justify-center">
            <span class="text-4xl">📦</span>
        </div>
    @endif
    <div class="p-4">
        <h3 class="font-medium text-white group-hover:text-primary transition-colors">{{ $product->title }}</h3>
        <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ $product->short_description }}</p>
        @if($product->price)
            <p class="text-sm font-medium text-accent mt-2">{{ number_format($product->price, 2) }} {{ $product->currency }}</p>
        @endif
    </div>
</a>
