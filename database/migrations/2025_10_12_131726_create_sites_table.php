<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This creates the sites table for managing client websites/domains
     * Sites are associated with companies and have account managers
     */
    public function up(): void
    {
        Schema::create('sites', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('domain', 255); // Domain name, required
            $table->boolean('is_live')->default(false); // Whether site is live
            $table->date('live_since')->nullable(); // Date when site went live
            $table->string('test_site', 255)->nullable(); // Test/staging site URL
            $table->enum('account_category', ['Managed', 'Premium', 'Dominate']); // Account tier
            $table->unsignedBigInteger('company_id')->nullable(); // Foreign key to companies
            $table->unsignedBigInteger('account_manager_id')->nullable(); // Foreign key to users
            $table->text('notes')->nullable(); // Additional notes about the site
            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sites');
    }
};