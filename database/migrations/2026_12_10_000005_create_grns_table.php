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
        Schema::create('grns', function (Blueprint $table) {
            $table->id();
            $table->string('grn_number', 50)->unique();
            $table->foreignId('purchase_order_id')->unique()->constrained('purchase_orders');
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->string('delivery_note_number', 100);
            $table->string('invoice_number', 100);
            $table->date('received_date')->index();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('received_by')->constrained('users');
            $table->timestamps();

            $table->unique(['vendor_id', 'delivery_note_number'], 'grns_vendor_sj_unique');
            $table->unique(['vendor_id', 'invoice_number'], 'grns_vendor_invoice_unique');
        });

        Schema::create('grn_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grn_id')->constrained('grns')->cascadeOnDelete();
            $table->foreignId('purchase_order_item_id')->nullable()->constrained('purchase_order_items')->nullOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->unsignedInteger('quantity_ordered');
            $table->unsignedInteger('quantity_received');
            $table->unsignedInteger('quantity_passed_qc');
            $table->unsignedInteger('quantity_failed_qc')->default(0);
            $table->unsignedInteger('quantity_shortage')->default(0);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->text('qc_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grn_items');
        Schema::dropIfExists('grns');
    }
};
