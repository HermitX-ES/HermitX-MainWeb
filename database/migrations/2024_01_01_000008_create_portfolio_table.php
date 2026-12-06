<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();

            // Campos traducibles
            $table->json('title');
            $table->json('description');            // descripción larga
            $table->json('short_description')->nullable(); // para cards

            // Metadatos del proyecto
            $table->string('client')->nullable();   // nombre del cliente (no público si es NDA)
            $table->boolean('show_client')->default(false);
            $table->json('services')->nullable();   // ["Diseño electrónico", "PCB"]
            $table->json('tags')->nullable();        // ["ESP32", "IoT", "PCB"]
            $table->string('url')->nullable();       // enlace al proyecto si es público

            // Fechas del proyecto
            $table->date('project_date')->nullable();

            // Visibilidad
            $table->boolean('active')->default(true);
            $table->boolean('featured')->default(false);
            $table->unsignedSmallInteger('order')->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio');
    }
};
