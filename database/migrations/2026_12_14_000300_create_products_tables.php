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
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->decimal('price_usd', 10, 2);
            $table->unsignedInteger('stock')->nullable()->comment('null = unlimited (digital)');
            $table->unsignedInteger('sold_count')->default(0);
            $table->string('badge')->nullable()->comment('bestseller | new');
            $table->string('cover_style')->default('claude')->comment('generated cover when no image');
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('name');
            $table->string('short_description', 300)->nullable();
            $table->text('description')->nullable();
            $table->text('terms')->nullable();
            $table->json('faq')->nullable()->comment('[{q, a}]');
            $table->unique(['product_id', 'locale']);
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->json('name')->comment('{id, en, zh}');
            $table->decimal('price_usd', 10, 2);
            $table->unsignedInteger('stock')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_translations');
        Schema::dropIfExists('products');
    }
};
