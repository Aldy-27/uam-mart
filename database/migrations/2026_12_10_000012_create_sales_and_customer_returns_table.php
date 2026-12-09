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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number', 50)->unique();
            $table->timestamp('sold_at')->index();
            $table->foreignId('cashier_id')->constrained('users');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('item_discount_total', 15, 2)->default(0);
            $table->string('transaction_discount_type', 20)->nullable(); // 'nominal' | 'percent'
            $table->decimal('transaction_discount_value', 15, 2)->default(0);
            $table->decimal('transaction_discount_amount', 15, 2)->default(0);
            $table->decimal('total_discount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2);
            $table->string('payment_method', 20)->default('cash');
            $table->decimal('paid_amount', 15, 2);
            $table->decimal('change_amount', 15, 2)->default(0);
            $table->string('status', 20)->default('completed')->index(); // 'completed' | 'voided'
            $table->text('void_reason')->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('voided_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->string('ownership_type', 20)->index(); // 'kopma' | 'titipan'
            $table->foreignId('consignor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->string('product_name');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('returned_quantity')->default(0);
            $table->decimal('selling_price', 15, 2);
            $table->decimal('cost_price', 15, 2)->default(0);
            $table->decimal('consignment_price', 15, 2)->default(0);
            $table->string('discount_type', 20)->nullable(); // 'nominal' | 'percent'
            $table->decimal('discount_value', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('allocated_transaction_discount', 15, 2)->default(0);
            $table->decimal('net_total', 15, 2);
            $table->boolean('is_below_consignment_price')->default(false);
            $table->foreignId('consignment_settlement_id')->nullable()->constrained('consignment_settlements')->nullOnDelete();
            $table->boolean('is_consignment_settled')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('customer_returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number', 50)->unique();
            $table->foreignId('sale_id')->constrained('sales');
            $table->timestamp('return_date')->index();
            $table->decimal('total_refund_amount', 15, 2)->default(0);
            $table->text('reason')->nullable();
            $table->foreignId('processed_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('customer_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_return_id')->constrained('customer_returns')->cascadeOnDelete();
            $table->foreignId('sale_item_id')->constrained('sale_items');
            $table->foreignId('product_id')->constrained('products');
            $table->string('ownership_type', 20); // 'kopma' | 'titipan'
            $table->foreignId('consignor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->unsignedInteger('quantity');
            $table->boolean('is_resellable')->default(true);
            $table->decimal('unit_refund_amount', 15, 2);
            $table->decimal('refund_subtotal', 15, 2);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('consignment_price', 15, 2)->default(0);
            $table->text('condition_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_return_items');
        Schema::dropIfExists('customer_returns');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
};
