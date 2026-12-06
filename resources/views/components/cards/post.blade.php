{{-- resources/views/components/cards/post.blade.php --}}
<a href="{{ route('blog.show', [app()->getLocale(), $post->slug]) }}"
   class="group block rounded-2xl border border-border-dark bg-card-dark overflow-hidden hover:-translate-y-1 hover:border-primary/40 transition-all duration-200">
    @if($post->getFirstMediaUrl('cover'))
        <div class="aspect-video bg-cover bg-center"
             style="background-image: url('{{ $post->getFirstMediaUrl('cover') }}')"></div>
    @endif
    <div class="p-4">
        @if($post->category)
            <span class="text-xs px-2 py-0.5 rounded-full bg-accent/20 text-accent mb-2 inline-block">
                {{ __('app.blog.categories.' . $post->category) }}
            </span>
        @endif
        <h3 class="font-medium text-white group-hover:text-primary transition-colors">{{ $post->title }}</h3>
        <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ $post->excerpt }}</p>
        @if($post->published_at)
            <p class="text-xs text-gray-500 mt-3">{{ $post->published_at->format('d M Y') }}</p>
        @endif
    </div>
</a>
