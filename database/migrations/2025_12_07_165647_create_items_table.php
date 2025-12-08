<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('sku', 100)->unique()->nullable(); // Артикул товара
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->integer('quantity')->default(0);
            $table->string('unit', 50)->default('шт'); // Единица измерения
            $table->integer('min_quantity')->default(1);
            $table->integer('max_quantity')->default(100);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->string('image')->nullable();
            $table->integer('views')->default(0);
            $table->integer('sales_count')->default(0);
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->timestamps();
            $table->softDeletes();

            // Индексы для оптимизации запросов
            $table->index(['category_id', 'is_available']);
            $table->index(['price', 'is_available']);
            $table->index('sku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
