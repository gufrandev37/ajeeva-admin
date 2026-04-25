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

            // PRD001
            $table->string('product_id')->unique();

            $table->string('name');

            $table->string('sku')->unique();

            // relations
            $table->foreignId('collection_id')
                  ->constrained('collections')
                  ->cascadeOnDelete();

            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->cascadeOnDelete();

            // product image
            $table->string('thumbnail')->nullable();

            // jewelry attributes
            $table->string('metal')->nullable();
            $table->string('purity')->nullable();

            $table->decimal('weight',8,2)->nullable();

            $table->decimal('price',12,2)->nullable();

            $table->enum('status',['active','draft','archived'])
                  ->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
