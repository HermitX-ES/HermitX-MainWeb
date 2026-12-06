{{-- resources/views/components/cards/portfolio.blade.php --}}
<a href="{{ route('portfolio.show', [app()->getLocale(), $project->slug]) }}"
   class="group block rounded-2xl border border-border-dark bg-card-dark overflow-hidden hover:-translate-y-1 hover:border-primary/40 transition-all duration-200">
    @if($project->getFirstMediaUrl('cover'))
        <div class="aspect-video bg-cover bg-center"
             style="background-image: url('{{ $project->getFirstMediaUrl('cover') }}')"></div>
    @else
        <div class="aspect-video bg-gray-800 flex items-center justify-center">
            <span class="text-4xl">🛠️</span>
        </div>
    @endif
    <div class="p-4">
        <h3 class="font-medium text-white group-hover:text-primary transition-colors">{{ $project->title }}</h3>
        <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ $project->short_description }}</p>
        @if(!empty($project->tags))
            <div class="flex flex-wrap gap-1 mt-3">
                @foreach(array_slice($project->tags, 0, 3) as $tag)
                    <span class="text-xs px-2 py-0.5 rounded bg-card-dark border border-border-dark text-gray-400">{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    </div>
</a>
