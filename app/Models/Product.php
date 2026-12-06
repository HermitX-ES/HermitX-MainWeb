<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Product extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia, SoftDeletes;

    public array $translatable = ['title', 'description', 'short_description', 'specs'];

    protected $fillable = [
        'slug', 'category_id', 'title', 'description', 'short_description',
        'specs', 'price', 'currency', 'active', 'featured', 'order', 'sku',
    ];

    protected $casts = [
        'active'   => 'boolean',
        'featured' => 'boolean',
        'price'    => 'decimal:2',
    ];

    // ── Relaciones ───────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ProductSection::class)->orderBy('order');
    }

    public function docSections(): HasMany
    {
        return $this->hasMany(ProductDocSection::class)->orderBy('order');
    }

    public function purchaseLinks(): MorphMany
    {
        return $this->morphMany(PurchaseLink::class, 'linkable')
                    ->where('active', true)
                    ->orderBy('order');
    }

    // ── Helpers ──────────────────────────────────────────────

    public function purchaseLinksFor(string $locale): Collection
    {
        return $this->purchaseLinks()
                    ->where(fn($q) => $q->whereNull('locale')
                                        ->orWhere('locale', $locale))
                    ->get();
    }

    public function hasDocs(): bool
    {
        return $this->docSections()->active()->exists();
    }

    // ── Media collections ────────────────────────────────────

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('main')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('documents');
        $this->addMediaCollection('schematics');
        $this->addMediaCollection('models3d');
        $this->addMediaCollection('libraries');
        $this->addMediaCollection('firmware');
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }
}
