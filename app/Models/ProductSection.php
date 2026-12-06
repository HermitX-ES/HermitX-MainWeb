<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class ProductSection extends Model
{
    use HasTranslations;

    public array $translatable = ['title', 'content'];

    protected $fillable = ['product_id', 'type', 'title', 'content', 'order', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('order');
    }
}
