<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\ShikiPhp\Shiki;
use Spatie\Translatable\HasTranslations;

class ProductDocBlock extends Model
{
    use HasTranslations;

    public array $translatable = ['content'];

    protected $table = 'product_doc_blocks';

    public const NON_TRANSLATABLE_TYPES = ['code', 'video', 'download'];

    protected $fillable = [
        'product_doc_section_id',
        'type',
        'content',
        'language',
        'alert_level',
        'meta',
        'order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'meta' => 'array',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(ProductDocSection::class, 'product_doc_section_id');
    }

    public function render(): string
    {
        return match ($this->type) {
            'code' => $this->renderCode(),
            'text' => $this->renderText(),
            'step' => $this->renderStep(),
            'warning' => $this->renderWarning(),
            'video' => $this->renderVideo(),
            'image' => $this->renderImage(),
            'download' => $this->renderDownload(),
            default => '',
        };
    }

    private function renderCode(): string
    {
        $raw = $this->getRawOriginal('content');
        $data = is_string($raw) ? json_decode($raw, true) : $raw;
        $code = $data['code'] ?? '';

        try {
            return Shiki::highlight(
                code: $code,
                language: $this->language ?? 'text',
                theme: 'github-dark',
            );
        } catch (\Exception $e) {
            return '<pre><code>' . e($code) . '</code></pre>';
        }
    }

    private function renderText(): string
    {
        return $this->content ?? '';
    }

    private function renderStep(): string
    {
        $data = is_string($this->content) ? json_decode($this->content, true) : $this->content;
        $locale = app()->getLocale();
        $step = $data[$locale] ?? $data['es'] ?? $data['en'] ?? [];

        return view('components.blocks.step', [
            'title' => $step['title'] ?? '',
            'body' => $step['body'] ?? '',
            'order' => $this->order,
        ])->render();
    }

    private function renderWarning(): string
    {
        return view('components.blocks.warning', [
            'content' => $this->content,
            'level' => $this->alert_level ?? 'info',
        ])->render();
    }

    private function renderVideo(): string
    {
        $raw = json_decode($this->getRawOriginal('content'), true);
        $url = $raw['url'] ?? '';
        return view('components.blocks.video', ['url' => $url])->render();
    }

    private function renderImage(): string
    {
        $meta = $this->meta ?? [];
        $locale = app()->getLocale();
        $caption = $meta['caption'][$locale] ?? $meta['caption']['es'] ?? null;

        return view('components.blocks.image', [
            'url' => $meta['url'] ?? null,
            'caption' => $caption,
            'meta' => $meta,
        ])->render();
    }

    private function renderDownload(): string
    {
        $locale = app()->getLocale();
        $content = is_array($this->content)
            ? ($this->content[$locale] ?? $this->content['es'] ?? '')
            : $this->content;

        $meta = $this->meta ?? [];
        $meta['url'] = $meta['url'] ?? '#';

        return view('components.blocks.download', [
            'label' => $content,
            'meta' => $meta,
        ])->render();
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('order');
    }
}
