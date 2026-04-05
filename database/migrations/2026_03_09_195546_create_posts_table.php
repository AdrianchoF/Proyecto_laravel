<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();       // URL única del post
            $table->text('excerpt');                // Resumen del post
            $table->mediumText('content');          // Contenido del post
            $table->string('image_path')->nullable(); // Imagen (puede ser nula)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();     // Usuario que sube el post
            $table->foreignId('category_id')->constrained()->cascadeOnDelete(); // Categoría del post
            $table->boolean('is_published')->default(false); // ¿Está publicado?
            $table->timestamp('published_at')->nullable();   // Fecha y hora de publicación
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
