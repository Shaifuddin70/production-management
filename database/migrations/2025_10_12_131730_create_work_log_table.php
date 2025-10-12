<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the work_log table for tracking time spent on tickets
     * Core feature for time tracking and work logging in the production management system
     */
    public function up(): void
    {
        Schema::create('work_log', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('ticket_id'); // Foreign key to tickets table
            $table->unsignedBigInteger('site_id'); // Foreign key to sites table
            $table->unsignedBigInteger('user_id'); // Foreign key to users table (who did the work)
            $table->text('ticket_desc'); // Description of work performed
            $table->integer('work_time_minutes'); // Time spent in minutes (e.g., 90, 150)
            $table->date('work_date'); // Date when work was performed
            $table->string('ticket_cat', 100); // Work category (Bug Fix, Feature, etc.)
            $table->unsignedBigInteger('category_id')->nullable(); // Foreign key to work_categories
            $table->text('comment')->nullable(); // Additional comments about the work
            $table->boolean('is_deleted')->default(false); // Soft delete flag
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft'); // Work log status
            $table->unsignedBigInteger('approved_by')->nullable(); // Foreign key to users table (who approved)
            $table->timestamp('approved_at')->nullable(); // When work log was approved
            $table->timestamps(); // created_at and updated_at timestamps
            $table->softDeletes(); // deleted_at timestamp for soft deletes
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_log');
    }
};