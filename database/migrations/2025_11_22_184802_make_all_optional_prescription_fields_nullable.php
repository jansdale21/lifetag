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
        Schema::table('prescriptions', function (Blueprint $table) {
            // Make all optional fields nullable
            $table->string('medication_name')->nullable()->change();
            $table->string('dosage')->nullable()->change();
            $table->string('frequency')->nullable()->change();
            $table->integer('quantity')->nullable()->change();
            $table->string('unit')->nullable()->change();
            $table->integer('refills_allowed')->nullable()->change();
            $table->date('prescribed_date')->nullable()->change();
            $table->bigInteger('prescribed_by')->unsigned()->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->string('medication_name')->nullable(false)->change();
            $table->string('dosage')->nullable(false)->change();
            $table->string('frequency')->nullable(false)->change();
            $table->integer('quantity')->nullable(false)->change();
            $table->string('unit')->nullable(false)->change();
            $table->integer('refills_allowed')->nullable(false)->change();
            $table->date('prescribed_date')->nullable(false)->change();
            $table->bigInteger('prescribed_by')->unsigned()->nullable(false)->change();
        });
    }
};
