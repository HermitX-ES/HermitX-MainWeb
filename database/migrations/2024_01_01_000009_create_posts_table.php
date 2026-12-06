<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();

            // Campos traducibles
            $table->json('title');
            $table->json('excerpt')->nullable();        // resumen corto para cards
            $table->json('body');                       // contenido completo (HTML/Markdown)

            // SEO
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();

            // Categorización
            $table->json('tags')->nullable();           // ["tutorial","ESP32","NFC"]
            $table->string('category')->nullable();     // tutorial | news | project | tip

            // Estado
            $table->boolean('active')->default(true);
            $table->boolean('featured')->default(false);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
