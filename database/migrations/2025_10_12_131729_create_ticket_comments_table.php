<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the ticket_comments table for threaded comments on tickets
     * Allows users to discuss and collaborate on ticket resolution
     */
    public function up(): void
    {
        Schema::create('ticket_comments', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('ticket_id')->nullable(); // Foreign key to tickets table
            $table->unsignedBigInteger('user_id')->nullable(); // Foreign key to users table (who commented)
            $table->text('comment'); // Comment content, required
            $table->integer('version')->default(1); // Version number for comment editing
            $table->boolean('is_active')->default(true); // Whether comment is active/visible
            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_comments');
    }
};