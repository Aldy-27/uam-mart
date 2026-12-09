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
        Schema::create('consignment_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number', 50)->unique();
            $table->foreignId('consignor_id')->constrained('vendors');
            $table->date('received_date')->index();
            $table->text('notes')->nullable();
            $table->foreignId('received_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('consignment_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consignment_receipt_id')->constrained('consignment_receipts')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->unsignedInteger('quantity');
            $table->decimal('consignment_price', 15, 2);
            $table->decimal('selling_price', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('consignment_returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number', 50)->unique();
            $table->foreignId('consignor_id')->constrained('vendors');
            $table->date('return_date')->index();
            $table->string('reason_type', 30)->index(); // 'tidak_laku' | 'rusak' | 'kedaluwarsa' | 'ditarik_penitip'
            $table->text('notes')->nullable();
            $table->foreignId('processed_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('consignment_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consignment_return_id')->constrained('consignment_returns')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->unsignedInteger('quantity');
            $table->decimal('consignment_price', 15, 2);
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consignment_return_items');
        Schema::dropIfExists('consignment_returns');
        Schema::dropIfExists('consignment_receipt_items');
        Schema::dropIfExists('consignment_receipts');
    }
};
