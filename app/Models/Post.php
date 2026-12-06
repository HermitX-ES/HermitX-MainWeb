<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\ShikiPhp\Shiki;
use Spatie\Translatable\HasTranslations;

class Post extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia, SoftDeletes;

    public array $translatable = ['title', 'excerpt', 'body', 'meta_title', 'meta_description'];

    protected $fillable = [
        'slug', 'author_id', 'title', 'excerpt', 'body', 'blocks',
        'meta_title', 'meta_description', 'tags', 'category',
        'active', 'featured', 'published_at',
    ];

    protected $casts = [
        'active'       => 'boolean',
        'featured'     => 'boolean',
        'tags'         => 'array',
        'blocks'       => 'array',
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'author_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->whereNotNull('published_at');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function renderBlocks(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $blocks  = $this->blocks ?? [];
        $html    = '';

        foreach ($blocks as $block) {
            $type = $block['type'] ?? 'text';

            $html .= match ($type) {
                'text'  => $this->renderTextBlock($block, $locale),
                'image' => $this->renderImageBlock($block, $locale),
                'code'  => $this->renderCodeBlock($block),
                'video' => $this->renderVideoBlock($block),
                default => '',
            };
        }

        return $html;
    }

    private function renderTextBlock(array $block, string $locale): string
    {
        return $block[$locale] ?? $block['es'] ?? $block['en'] ?? '';
    }

    private function renderImageBlock(array $block, string $locale): string
    {
        // Uploaded file takes priority over manual URL
        $url = isset($block['file']) && $block['file']
            ? Storage::disk('public')->url($block['file'])
            : ($block['url'] ?? '');

        if (! $url) {
            return '';
        }

        $alt     = $block['caption_' . $locale] ?? $block['caption_es'] ?? '';
        $caption = $alt;

        $img = '<figure class="my-8">'
            . '<img src="' . e($url) . '" alt="' . e($alt) . '" class="w-full rounded-xl"/>';

        if ($caption) {
            $img .= '<figcaption class="text-center text-sm text-gray-500 mt-2">' . e($caption) . '</figcaption>';
        }

        return $img . '</figure>';
    }

    private function renderVideoBlock(array $block): string
    {
        $url = $block['url'] ?? '';

        if (! $url) {
            return '';
        }

        // Convert YouTube/Vimeo watch URLs to embed
        if (str_contains($url, 'youtube.com/watch')) {
            parse_str(parse_url($url, PHP_URL_QUERY), $params);
            $embed = 'https://www.youtube.com/embed/' . ($params['v'] ?? '');
        } elseif (str_contains($url, 'youtu.be/')) {
            $embed = 'https://www.youtube.com/embed/' . basename(parse_url($url, PHP_URL_PATH));
        } elseif (str_contains($url, 'vimeo.com/')) {
            $embed = 'https://player.vimeo.com/video/' . basename(parse_url($url, PHP_URL_PATH));
        } else {
            $embed = $url;
        }

        return '<div class="my-8 aspect-video rounded-xl overflow-hidden">'
            . '<iframe src="' . e($embed) . '" class="w-full h-full" allowfullscreen '
            . 'allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">'
            . '</iframe>'
            . '</div>';
    }

    private function renderCodeBlock(array $block): string
    {
        $code     = $block['code'] ?? '';
        $language = $block['language'] ?? 'text';

        try {
            $highlighted = Shiki::highlight(
                code: $code,
                language: $language,
                theme: 'github-dark',
            );
        } catch (\Exception) {
            $highlighted = '<pre><code>' . e($code) . '</code></pre>';
        }

        return '<div class="my-6 relative">' . $highlighted . '</div>';
    }
}
