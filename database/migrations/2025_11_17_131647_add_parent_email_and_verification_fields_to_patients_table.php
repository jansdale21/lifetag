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
        Schema::table('patients', function (Blueprint $table) {
            $table->string('parent_email')->nullable()->after('email');
            $table->boolean('parent_created')->default(false)->after('created_via_appointment');
            $table->boolean('pending_admin_review')->default(false)->after('parent_created');
            $table->timestamp('admin_reviewed_at')->nullable()->after('pending_admin_review');
            $table->unsignedBigInteger('admin_reviewed_by')->nullable()->after('admin_reviewed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['parent_email', 'parent_created', 'pending_admin_review', 'admin_reviewed_at', 'admin_reviewed_by']);
        });
    }
};
