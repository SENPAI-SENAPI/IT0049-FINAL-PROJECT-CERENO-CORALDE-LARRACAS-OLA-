<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->foreignId('sale_id')
                ->after('id')
                ->constrained('sales')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->after('sale_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->integer('quantity')->after('product_id');
            $table->decimal('unit_price', 10, 2)->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropForeign(['sale_id']);
            $table->dropForeign(['product_id']);

            $table->dropColumn([
                'sale_id',
                'product_id',
                'quantity',
                'unit_price',
            ]);
        });
    }
};