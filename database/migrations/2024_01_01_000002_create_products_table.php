<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            // Campos traducibles (spatie/laravel-translatable)
            $table->json('title');                  // {"es": "Lector NFC", "en": "NFC Reader"}
            $table->json('description');            // texto largo traducido
            $table->json('short_description')->nullable(); // extracto para cards
            $table->json('specs')->nullable();      // tabla de especificaciones traducida

            // Precio base (referencia interna, los links tienen price_override)
            $table->decimal('price', 8, 2)->nullable();
            $table->string('currency', 3)->default('EUR');

            // Estado y visibilidad
            $table->boolean('active')->default(true);
            $table->boolean('featured')->default(false);
            $table->unsignedSmallInteger('order')->default(0);

            // SKU interno (útil para el ERP)
            $table->string('sku')->nullable()->unique();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
