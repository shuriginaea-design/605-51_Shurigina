<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dish_id');      // БЕЗ constrained!
            $table->unsignedBigInteger('ingredient_id'); // БЕЗ constrained!
            $table->decimal('quantity', 10, 3);
            $table->string('unit', 50)->default('г');
            $table->text('preparation_notes')->nullable();
            $table->boolean('is_optional')->default(false);
            $table->integer('step_number')->default(1);
            $table->timestamps();

            $table->unique(['dish_id', 'ingredient_id', 'step_number']);
            $table->index(['dish_id', 'step_number']);
            $table->index('ingredient_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
