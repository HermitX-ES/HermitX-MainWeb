<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('locale', 5)->default('es'); // idioma desde el que escribió
            $table->string('type')->default('general'); // general | quote | support
            $table->boolean('read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->text('notes')->nullable();          // notas internas del admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
