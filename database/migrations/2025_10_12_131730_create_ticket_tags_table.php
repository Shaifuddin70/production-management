<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the ticket_tags pivot table for many-to-many relationship
     * Links tickets with tags for categorization and filtering
     */
    public function up(): void
    {
        Schema::create('ticket_tags', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('ticket_id'); // Foreign key to tickets table
            $table->unsignedBigInteger('tag_id'); // Foreign key to tags table
            $table->unsignedBigInteger('assigned_by')->nullable(); // Foreign key to users table (who assigned the tag)
            $table->timestamp('created_at')->useCurrent(); // When tag was assigned
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_tags');
    }
};