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
            // Add normalized address fields
            $table->string('address_line_1')->nullable()->after('contact_number');
            $table->string('address_line_2')->nullable()->after('address_line_1');
            $table->string('barangay')->nullable()->after('address_line_2');
            $table->string('city')->nullable()->after('barangay');
            $table->string('province')->nullable()->after('city');
            $table->string('postal_code')->nullable()->after('province');
            $table->string('country')->default('Philippines')->after('postal_code');

            // Remove old address field
            $table->dropColumn('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Restore old address field
            $table->text('address')->nullable()->after('contact_number');

            // Remove normalized fields
            $table->dropColumn([
                'address_line_1',
                'address_line_2',
                'barangay',
                'city',
                'province',
                'postal_code',
                'country',
            ]);
        });
    }
};
