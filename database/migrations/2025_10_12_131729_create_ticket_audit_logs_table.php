<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the ticket_audit_logs table for tracking ticket changes
     * Provides audit trail for status changes, assignments, priority changes, etc.
     */
    public function up(): void
    {
        Schema::create('ticket_audit_logs', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('ticket_id'); // Foreign key to tickets table
            $table->unsignedBigInteger('user_id'); // Foreign key to users table (who made the change)
            $table->enum('action_type', [
                'Status Change',
                'Assignment', 
                'Priority Change',
                'Comment Edited',
                'Ticket Edited'
            ]); // Type of action performed
            $table->text('old_value')->nullable(); // Previous value
            $table->text('new_value')->nullable(); // New value
            $table->text('comment')->nullable(); // Additional comment about the change
            $table->timestamp('created_at')->useCurrent(); // When the change occurred
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_audit_logs');
    }
};