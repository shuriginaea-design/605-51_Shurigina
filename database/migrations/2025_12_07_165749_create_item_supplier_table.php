<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_supplier', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            $table->decimal('supply_price', 10, 2); // Цена поставки
            $table->integer('delivery_days')->default(7); // Дни доставки
            $table->boolean('is_primary')->default(false); // Основной поставщик
            $table->timestamps();

            // Составной уникальный ключ
            $table->unique(['item_id', 'supplier_id']);
            $table->index(['item_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_supplier');
    }
};
