<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class ProductDocSection extends Model
{
    use HasTranslations;

    public array $translatable = ['title', 'description'];

    protected $table = 'product_doc_sections';

    protected $fillable = [
        'product_id', 'type', 'title', 'description', 'order', 'active',
    ];

    protected $casts = ['active' => 'boolean'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(ProductDocBlock::class, 'product_doc_section_id')->orderBy('order');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('order');
    }
}
