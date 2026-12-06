<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            // Tipo de sección predefinido
            // 'overview'  → descripción general
            // 'specs'     → tabla de especificaciones
            // 'gallery'   → galería de imágenes
            // 'faq'       → preguntas frecuentes
            // 'related'   → productos relacionados
            // 'custom'    → sección libre
            $table->string('type')->default('custom');

            $table->json('title');              // {"es": "Características", "en": "Features"}
            $table->json('content')->nullable(); // contenido rico traducido
            $table->unsignedSmallInteger('order')->default(0);
            $table->boolean('active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_sections');
    }
};
