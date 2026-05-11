<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('name');
            $blueprint->string('slug')->unique();
            $blueprint->timestamps();
        });

        Schema::create('books', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('category_id')->constrained()->onDelete('cascade');
            $blueprint->string('title');
            $blueprint->string('author');
            $blueprint->string('isbn')->nullable();
            $blueprint->text('description')->nullable();
            $blueprint->decimal('price', 8, 2);
            $blueprint->integer('stock')->default(0);
            $blueprint->boolean('is_available')->default(true);
            $blueprint->string('image_url')->nullable();
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
        Schema::dropIfExists('categories');
    }
};
