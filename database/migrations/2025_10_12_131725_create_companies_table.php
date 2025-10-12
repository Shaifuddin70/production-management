<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the companies table matching the exact schema from pm_test.sql
     * Companies represent client organizations in the production management system
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('company_name', 150); // Company name, required
            $table->string('street_address', 255)->nullable(); // Street address, optional
            $table->string('city', 100)->nullable(); // City, optional
            $table->string('state', 100)->nullable(); // State/province, optional
            $table->string('zip', 20)->nullable(); // ZIP/postal code, optional
            $table->unsignedBigInteger('contact_person_id')->nullable(); // Foreign key to users table
            $table->string('phone', 20)->nullable(); // Contact phone, optional
            $table->string('email', 150)->nullable(); // Contact email, optional
            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};