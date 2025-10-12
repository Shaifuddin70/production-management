<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the users table matching the exact schema from pm_test.sql
     * Users represent all people in the system (admins, managers, developers, clients)
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('username', 100)->unique(); // Username, required and unique
            $table->string('email', 150)->unique(); // Email, required and unique
            $table->string('full_name', 150)->nullable(); // Full name, optional
            $table->unsignedBigInteger('role_id')->nullable(); // Foreign key to roles table (will be added later)
            $table->string('company', 150)->nullable(); // Company name, optional
            $table->string('photo', 255)->nullable(); // Profile photo path, optional
            $table->string('job_title', 100)->nullable(); // Job title, optional
            $table->string('phone', 20)->nullable(); // Phone number, optional
            $table->date('date_of_birth')->nullable(); // Date of birth, optional
            $table->string('password')->nullable(); // Password (nullable for API-only users)
            $table->timestamp('email_verified_at')->nullable(); // Email verification timestamp
            $table->rememberToken(); // Remember token for "remember me" functionality
            $table->timestamps(); // created_at and updated_at timestamps
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
