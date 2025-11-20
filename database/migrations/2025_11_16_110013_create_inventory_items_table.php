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
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();

            // Item Classification
            $table->enum('type', ['medicine', 'vitamin', 'vaccine'])->index();
            $table->string('name'); // e.g., "Paracetamol", "Vitamin C", "MMR Vaccine"
            $table->string('brand')->nullable(); // e.g., "Biogesic", "Ceelin", "GSK"
            $table->string('generic_name')->nullable(); // Generic name for medicines

            // Item Details
            $table->string('category')->nullable(); // e.g., "Antipyretic", "Multivitamin", "Live Attenuated"
            $table->string('dosage_form')->nullable(); // e.g., "Tablet", "Syrup", "Injection"
            $table->string('strength')->nullable(); // e.g., "500mg", "100mg/5ml", "0.5ml"
            $table->text('description')->nullable();

            // Stock Information
            $table->integer('quantity_in_stock')->default(0);
            $table->integer('minimum_stock_level')->default(10); // Alert threshold
            $table->string('unit')->default('pieces'); // pieces, bottles, vials, boxes

            // Batch Information
            $table->string('batch_number')->nullable();
            $table->date('manufacture_date')->nullable();
            $table->date('expiry_date')->nullable();

            // Pricing
            $table->decimal('unit_cost', 10, 2)->nullable(); // Cost per unit
            $table->decimal('selling_price', 10, 2)->nullable(); // Price to charge

            // Supplier Information
            $table->string('supplier_name')->nullable();
            $table->string('supplier_contact')->nullable();

            // Storage & Handling
            $table->string('storage_location')->nullable(); // e.g., "Refrigerator", "Cabinet A", "Shelf 3"
            $table->text('storage_requirements')->nullable(); // e.g., "Store at 2-8°C"
            $table->text('handling_instructions')->nullable();

            // Status & Tracking
            $table->boolean('is_active')->default(true);
            $table->boolean('requires_prescription')->default(false);
            $table->boolean('is_controlled_substance')->default(false);

            // Metadata
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for better performance
            $table->index(['type', 'is_active']);
            $table->index('expiry_date');
            $table->index('quantity_in_stock');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
