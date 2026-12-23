<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_sites', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('type')->nullable();
            $table->string('category')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->json('units')->nullable();
            $table->unsignedInteger('quota')->default(0);
            $table->string('status')->default('Aktif');
            $table->date('mou_until')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('practice_site_study_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_site_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_program_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['practice_site_id', 'study_program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_site_study_program');
        Schema::dropIfExists('practice_sites');
    }
};
