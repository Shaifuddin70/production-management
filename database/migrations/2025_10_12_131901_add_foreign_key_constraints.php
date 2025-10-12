<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration adds foreign key constraints after all tables are created
     * to avoid dependency issues during initial table creation
     */
    public function up(): void
    {
        // Add foreign key constraint for users.role_id -> roles.id (Spatie roles table)
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles');
        });
        
        // Add foreign key constraint for companies.contact_person_id -> users.id
        Schema::table('companies', function (Blueprint $table) {
            $table->foreign('contact_person_id')->references('id')->on('users');
        });
        
        // Add foreign key constraint for sites.company_id -> companies.id
        Schema::table('sites', function (Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('companies');
        });
        
        // Add foreign key constraint for sites.account_manager_id -> users.id
        Schema::table('sites', function (Blueprint $table) {
            $table->foreign('account_manager_id')->references('id')->on('users');
        });
        
        // Add foreign key constraints for tickets table
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreign('domain_id')->references('id')->on('sites');
            $table->foreign('assigned_to_id')->references('id')->on('users');
            $table->foreign('status_id')->references('id')->on('ticket_statuses');
            $table->foreign('priority_id')->references('id')->on('ticket_priorities');
        });
        
        // Add foreign key constraints for ticket_attachments table
        Schema::table('ticket_attachments', function (Blueprint $table) {
            $table->foreign('ticket_id')->references('id')->on('tickets');
            $table->foreign('user_id')->references('id')->on('users');
        });
        
        // Add foreign key constraints for ticket_audit_logs table
        Schema::table('ticket_audit_logs', function (Blueprint $table) {
            $table->foreign('ticket_id')->references('id')->on('tickets');
            $table->foreign('user_id')->references('id')->on('users');
        });
        
        // Add foreign key constraints for ticket_comments table
        Schema::table('ticket_comments', function (Blueprint $table) {
            $table->foreign('ticket_id')->references('id')->on('tickets');
            $table->foreign('user_id')->references('id')->on('users');
        });
        
        // Add foreign key constraints for ticket_tags table
        Schema::table('ticket_tags', function (Blueprint $table) {
            $table->foreign('ticket_id')->references('id')->on('tickets');
            $table->foreign('tag_id')->references('id')->on('tags');
            $table->foreign('assigned_by')->references('id')->on('users');
        });
        
        // Add foreign key constraints for work_log table
        Schema::table('work_log', function (Blueprint $table) {
            $table->foreign('ticket_id')->references('id')->on('tickets');
            $table->foreign('site_id')->references('id')->on('sites');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('category_id')->references('id')->on('work_categories');
            $table->foreign('approved_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key constraints in reverse order
        Schema::table('work_log', function (Blueprint $table) {
            $table->dropForeign(['ticket_id']);
            $table->dropForeign(['site_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['category_id']);
            $table->dropForeign(['approved_by']);
        });
        
        Schema::table('ticket_tags', function (Blueprint $table) {
            $table->dropForeign(['ticket_id']);
            $table->dropForeign(['tag_id']);
            $table->dropForeign(['assigned_by']);
        });
        
        Schema::table('ticket_comments', function (Blueprint $table) {
            $table->dropForeign(['ticket_id']);
            $table->dropForeign(['user_id']);
        });
        
        Schema::table('ticket_audit_logs', function (Blueprint $table) {
            $table->dropForeign(['ticket_id']);
            $table->dropForeign(['user_id']);
        });
        
        Schema::table('ticket_attachments', function (Blueprint $table) {
            $table->dropForeign(['ticket_id']);
            $table->dropForeign(['user_id']);
        });
        
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['domain_id']);
            $table->dropForeign(['assigned_to_id']);
            $table->dropForeign(['status_id']);
            $table->dropForeign(['priority_id']);
        });
        
        Schema::table('sites', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropForeign(['account_manager_id']);
        });
        
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['contact_person_id']);
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
        });
    }
};