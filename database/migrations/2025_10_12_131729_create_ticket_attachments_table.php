<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the ticket_attachments table for file attachments on tickets
     * Allows users to attach files (screenshots, documents, etc.) to tickets
     */
    public function up(): void
    {
        Schema::create('ticket_attachments', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('ticket_id'); // Foreign key to tickets table
            $table->unsignedBigInteger('user_id'); // Foreign key to users table (who uploaded)
            $table->string('file_path', 255); // Path to stored file
            $table->string('file_name', 255)->nullable(); // Original filename
            $table->string('file_type', 100)->nullable(); // MIME type or file extension
            $table->timestamp('uploaded_at')->useCurrent(); // When file was uploaded
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_attachments');
    }
};