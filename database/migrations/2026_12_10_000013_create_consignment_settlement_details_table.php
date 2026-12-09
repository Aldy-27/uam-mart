<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consignment_settlement_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consignment_settlement_id')->constrained('consignment_settlements')->cascadeOnDelete();
            $table->string('item_type', 30); // 'sale' | 'customer_return' | 'void_adjustment' | 'return_adjustment'
            $table->foreignId('sale_item_id')->nullable()->constrained('sale_items')->nullOnDelete();
            $table->foreignId('customer_return_item_id')->nullable()->constrained('customer_return_items')->nullOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->integer('quantity');
            $table->decimal('consignment_price', 15, 2);
            $table->decimal('amount', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('consignment_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consignor_id')->constrained('vendors');
            $table->string('source_type', 30); // 'void_sale' | 'customer_return'
            $table->foreignId('sale_item_id')->constrained('sale_items');
            $table->foreignId('customer_return_item_id')->nullable()->constrained('customer_return_items')->nullOnDelete();
            $table->foreignId('original_settlement_id')->constrained('consignment_settlements');
            $table->foreignId('applied_settlement_id')->nullable()->constrained('consignment_settlements')->nullOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('consignment_price', 15, 2);
            $table->decimal('deduction_amount', 15, 2);
            $table->boolean('is_applied')->default(false)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consignment_adjustments');
        Schema::dropIfExists('consignment_settlement_items');
    }
};
