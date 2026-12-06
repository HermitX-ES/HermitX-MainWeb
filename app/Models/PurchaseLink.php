<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Translatable\HasTranslations;

class PurchaseLink extends Model
{
    use HasTranslations;

    public array $translatable = ['label'];

    protected $fillable = [
        'linkable_id', 'linkable_type', 'store', 'label',
        'url', 'locale', 'price_override', 'currency', 'active', 'order',
    ];

    protected $casts = [
        'active'         => 'boolean',
        'price_override' => 'decimal:2',
    ];

    public const STORES = [
        'amazon'   => 'Amazon',
        'lectronz' => 'Lectronz',
        'shopify'  => 'Shopify',
        'tindie'   => 'Tindie',
        'etsy'     => 'Etsy',
        'other'    => 'Other',
    ];

    public function linkable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Etiqueta visible: usa la traducción si existe, si no genera una por defecto.
     */
    public function getDisplayLabel(): string
    {
        if ($this->label) {
            return $this->label;
        }

        $storeName = self::STORES[$this->store] ?? ucfirst($this->store);
        return __('app.products.buy_on', ['store' => $storeName]);
    }
}
