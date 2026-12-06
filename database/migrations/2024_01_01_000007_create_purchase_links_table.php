<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_links', function (Blueprint $table) {
            $table->id();

            // Relación polimórfica: funciona con Product, Module, o cualquier modelo futuro
            $table->morphs('linkable'); // genera linkable_id + linkable_type

            // Tienda
            // amazon | lectronz | shopify | tindie | etsy | other
            $table->string('store');

            // Nombre visible del botón (traducible)
            // {"es": "Comprar en Amazon", "en": "Buy on Amazon"}
            // Si es null se autogenera desde 'store'
            $table->json('label')->nullable();

            // URL de compra
            $table->string('url');

            // Locale específico (null = aparece en todos los idiomas)
            // Útil para amazon.es (solo ES) vs amazon.com (solo EN)
            $table->string('locale', 5)->nullable(); // es | en | null

            // Precio en esta tienda (si difiere del precio base del producto)
            $table->decimal('price_override', 8, 2)->nullable();
            $table->string('currency', 3)->nullable(); // si difiere del producto

            // Control
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('order')->default(0); // orden de aparición de botones

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_links');
    }
};
