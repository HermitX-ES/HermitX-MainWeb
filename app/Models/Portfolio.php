<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Portfolio extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia, SoftDeletes;

    protected $table = 'portfolio';

    public array $translatable = ['title', 'description', 'short_description'];

    protected $fillable = [
        'slug', 'title', 'description', 'short_description',
        'client', 'show_client', 'services', 'tags',
        'url', 'project_date', 'active', 'featured', 'order',
    ];

    protected $casts = [
        'active'       => 'boolean',
        'featured'     => 'boolean',
        'show_client'  => 'boolean',
        'services'     => 'array',
        'tags'         => 'array',
        'project_date' => 'date',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('order');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }
}
