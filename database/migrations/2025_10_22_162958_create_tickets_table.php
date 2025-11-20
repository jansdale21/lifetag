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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique(); // e.g., TKT-001234
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // parent user
            $table->foreignId('patient_id')->nullable()->constrained('patients')->onDelete('set null');
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('set null');
            $table->enum('category', ['appointment', 'medical_question', 'prescription', 'general'])->default('general');
            $table->enum('priority', ['low', 'normal', 'urgent'])->default('normal');
            $table->enum('status', ['open', 'in_progress', 'waiting_for_parent', 'resolved', 'closed'])->default('open');
            $table->string('subject');
            $table->text('description');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null'); // admin/staff
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('ticket_number', 'idx_ticket_number');
            $table->index('created_by', 'idx_ticket_creator');
            $table->index('status', 'idx_ticket_status');
            $table->index('priority', 'idx_ticket_priority');
        });

        // Ticket replies/messages
        Schema::create('ticket_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('message');
            $table->boolean('is_internal_note')->default(false); // admin-only notes
            $table->timestamps();
            $table->softDeletes();

            $table->index('ticket_id', 'idx_reply_ticket');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_replies');
        Schema::dropIfExists('tickets');
    }
};
