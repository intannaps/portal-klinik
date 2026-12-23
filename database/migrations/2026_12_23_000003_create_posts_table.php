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
            $table->string('title');
            $table->string('type')->default('berita');
            $table->string('category')->nullable();
            $table->text('excerpt')->nullable();
            $table->json('content')->nullable();
            $table->foreignId('author_id')->constrained('users')->nullOnDelete();
            $table->string('status')->default('draft');
            $table->dateTime('published_at')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
