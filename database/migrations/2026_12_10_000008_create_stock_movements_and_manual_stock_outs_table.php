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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('ownership_type', 20)->index(); // 'kopma' | 'titipan'
            $table->string('direction', 20)->index(); // 'in' | 'out' | 'adjustment'
            $table->string('source_type', 50)->index();
            $table->nullableMorphs('reference');
            $table->string('reference_number', 100)->nullable()->index();
            $table->integer('quantity_change');
            $table->unsignedInteger('stock_before');
            $table->unsignedInteger('stock_after');
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('moving_average_after', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamp('movement_date')->index();
            $table->timestamps();

            $table->index(['product_id', 'movement_date']);
            $table->index(['ownership_type', 'movement_date']);
        });

        Schema::create('manual_stock_outs', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 50)->unique();
            $table->foreignId('product_id')->constrained('products');
            $table->string('ownership_type', 20)->index(); // 'kopma' | 'titipan'
            $table->unsignedInteger('quantity');
            $table->string('reason_type', 30)->index(); // 'rusak' | 'hilang' | 'kedaluwarsa' | 'lainnya'
            $table->text('reason');
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->timestamp('occurred_at')->index();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_stock_outs');
        Schema::dropIfExists('stock_movements');
    }
};
