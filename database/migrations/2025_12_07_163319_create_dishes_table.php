<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->text('cooking_instructions')->nullable();
            $table->integer('preparation_time')->nullable(); // В минутах
            $table->integer('cooking_time')->nullable(); // В минутах
            $table->integer('servings')->default(1);
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('cost', 10, 2)->nullable(); // Себестоимость
            $table->string('image')->nullable();
            $table->boolean('is_vegetarian')->default(false);
            $table->boolean('is_vegan')->default(false);
            $table->boolean('is_gluten_free')->default(false);
            $table->boolean('is_spicy')->default(false);
            $table->integer('calories')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->timestamps();
            $table->softDeletes();

            // Индексы для фильтрации
            $table->index(['category_id', 'is_vegetarian']);
            $table->index(['category_id', 'is_vegan']);
            $table->index(['category_id', 'difficulty']);
            $table->index('calories');

            // Проверочные ограничения через условные индексы
            $table->index(['id', 'price'], 'dishes_price_check');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
