<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the tickets table - the core entity for the ticket management system
     * Tickets represent work requests/issues that need to be tracked and resolved
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('domain_id')->nullable(); // Foreign key to sites table
            $table->string('subject', 255); // Ticket subject/title, required
            $table->unsignedBigInteger('assigned_to_id')->nullable(); // Foreign key to users table
            $table->unsignedBigInteger('status_id')->default(1); // Foreign key to ticket_statuses
            $table->unsignedBigInteger('priority_id')->default(1); // Foreign key to ticket_priorities
            $table->timestamps(); // created_at and updated_at timestamps
            $table->softDeletes(); // deleted_at timestamp for soft deletes
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};