<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();

            // Link to inventory item
            $table->foreignId('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();

            // Movement Type
            $table->enum('type', ['in', 'out', 'adjustment', 'expired', 'damaged', 'returned']);

            // Quantity
            $table->integer('quantity'); // Positive for IN, Negative for OUT
            $table->integer('quantity_before'); // Stock level before transaction
            $table->integer('quantity_after'); // Stock level after transaction

            // Reference Information
            $table->string('reference_type')->nullable(); // Prescription, Vaccination, Purchase Order, etc.
            $table->unsignedBigInteger('reference_id')->nullable(); // ID of the reference record

            // Transaction Details
            $table->text('reason')->nullable(); // e.g., "Patient prescription", "New stock delivery", "Expired"
            $table->date('transaction_date')->default(DB::raw('CURRENT_DATE'));

            // Cost Tracking
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();

            // User Tracking
            $table->foreignId('performed_by')->constrained('users')->cascadeOnDelete();

            // Metadata
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['inventory_item_id', 'type']);
            $table->index('transaction_date');
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
