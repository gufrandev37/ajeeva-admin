<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {

            $table->id();

            // Example CAT001
            $table->string('category_id')->unique();

            // relation with collections table
            $table->foreignId('collection_id')
                  ->constrained('collections')
                  ->cascadeOnDelete();

            $table->string('name');

            $table->string('thumbnail')->nullable();
            $table->string('banner')->nullable();

            $table->string('meta_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();

            $table->integer('display_order')->default(0);

            $table->enum('layout',['grid','list'])->default('grid');

            $table->boolean('is_visible')->default(true);
            $table->boolean('is_pinned')->default(false);

            $table->enum('status',['active','draft'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }

};
