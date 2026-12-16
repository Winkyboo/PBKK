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
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('sku', 60)->unique();
            $table->string('name', 180);
            $table->string('slug', 200)->unique();
            $table->string('short_description', 255)->nullable();
            $table->text('description');
            $table->decimal('price', 12, 2)->index();
            $table->decimal('original_price', 12, 2)->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('weight_grams')->default(250);
            $table->string('image')->nullable();
            $table->boolean('is_flash_sale')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sold_count')->default(0)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['store_id', 'is_active']);
            $table->index(['category_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
