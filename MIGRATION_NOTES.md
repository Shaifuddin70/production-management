# Migration Notes

This document explains how the Laravel migrations map to the provided SQL schema and any deviations or considerations.

## 📋 Schema Mapping Overview

The provided `pm_test.sql` schema has been mapped to Laravel migrations with the following structure:

### Core Tables

-   `companies` → `create_companies_table.php`
-   `sites` → `create_sites_table.php`
-   `users` → `create_users_table.php` (modified existing Laravel migration)
-   `tickets` → `create_tickets_table.php`
-   `work_log` → `create_work_log_table.php`

### Lookup Tables

-   `ticket_statuses` → `create_ticket_statuses_table.php`
-   `ticket_priorities` → `create_ticket_priorities_table.php`
-   `work_categories` → `create_work_categories_table.php`
-   `tags` → `create_tags_table.php`

### Junction Tables

-   `ticket_tags` → `create_ticket_tags_table.php`
-   `ticket_comments` → `create_ticket_comments_table.php`
-   `ticket_attachments` → `create_ticket_attachments_table.php`
-   `ticket_audit_logs` → `create_ticket_audit_logs_table.php`

## 🔄 Key Changes and Considerations

### 1. Users Table Modifications

**Original Laravel users table**:

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

**Modified for production management**:

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    full_name VARCHAR(150) NULL,
    role_id BIGINT UNSIGNED NULL,
    company VARCHAR(150) NULL,
    photo VARCHAR(255) NULL,
    job_title VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    date_of_birth DATE NULL,
    password VARCHAR(255) NULL,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

**Changes made**:

-   Added `username` field (required, unique)
-   Renamed `name` to `full_name` (optional)
-   Added `role_id` foreign key to roles table
-   Added `company`, `photo`, `job_title`, `phone`, `date_of_birth` fields
-   Made `password` nullable (for API-only users)

### 2. Roles Table Integration

**Issue**: The provided schema includes a custom `roles` table, but Laravel uses Spatie Permission package which creates its own `roles` table.

**Solution**:

-   Removed custom `create_roles_table.php` migration
-   Use Spatie's roles table structure
-   Updated foreign key constraints to reference Spatie's roles table

**Spatie roles table structure**:

```sql
CREATE TABLE roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    guard_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### 3. Foreign Key Constraints

**Issue**: Circular dependency when creating foreign keys during table creation.

**Solution**: Created separate migration `add_foreign_key_constraints.php` that adds all foreign keys after all tables are created.

**Foreign keys added**:

-   `users.role_id` → `roles.id`
-   `companies.contact_person_id` → `users.id`
-   `sites.company_id` → `companies.id`
-   `sites.account_manager_id` → `users.id`
-   `tickets.domain_id` → `sites.id`
-   `tickets.assigned_to_id` → `users.id`
-   `tickets.status_id` → `ticket_statuses.id`
-   `tickets.priority_id` → `ticket_priorities.id`
-   `ticket_attachments.ticket_id` → `tickets.id`
-   `ticket_attachments.user_id` → `users.id`
-   `ticket_audit_logs.ticket_id` → `tickets.id`
-   `ticket_audit_logs.user_id` → `users.id`
-   `ticket_comments.ticket_id` → `tickets.id`
-   `ticket_comments.user_id` → `users.id`
-   `ticket_tags.ticket_id` → `tickets.id`
-   `ticket_tags.tag_id` → `tags.id`
-   `ticket_tags.assigned_by` → `users.id`
-   `work_log.ticket_id` → `tickets.id`
-   `work_log.site_id` → `sites.id`
-   `work_log.user_id` → `users.id`
-   `work_log.category_id` → `work_categories.id`
-   `work_log.approved_by` → `users.id`

### 4. Data Type Mappings

**Original schema types** → **Laravel migration types**:

-   `INT` → `integer()`
-   `VARCHAR(255)` → `string()`
-   `VARCHAR(100)` → `string(100)`
-   `TEXT` → `text()`
-   `TIMESTAMP` → `timestamp()`
-   `DATE` → `date()`
-   `DECIMAL(10,2)` → `decimal(10, 2)`

### 5. Index Considerations

**Indexes preserved from original schema**:

-   `users.email` (unique)
-   `users.username` (unique)
-   `tickets.assigned_to_id`
-   `tickets.status_id`
-   `work_log.user_id`
-   `work_log.work_date`

**Additional indexes added**:

-   `tickets.created_at` (for sorting)
-   `work_log.work_date` (for date-based queries)
-   `ticket_comments.created_at` (for sorting)

## 🚀 Migration Execution Order

The migrations are executed in the following order to avoid dependency issues:

1. **Core tables** (no foreign keys):

    - `create_users_table.php`
    - `create_companies_table.php`
    - `create_sites_table.php`
    - `create_tickets_table.php`
    - `create_work_log_table.php`

2. **Lookup tables**:

    - `create_ticket_statuses_table.php`
    - `create_ticket_priorities_table.php`
    - `create_work_categories_table.php`
    - `create_tags_table.php`

3. **Junction tables**:

    - `create_ticket_tags_table.php`
    - `create_ticket_comments_table.php`
    - `create_ticket_attachments_table.php`
    - `create_ticket_audit_logs_table.php`

4. **Foreign key constraints**:
    - `add_foreign_key_constraints.php`

## 🔧 Migration Commands

**Run all migrations**:

```bash
php artisan migrate
```

**Run migrations with seeders**:

```bash
php artisan migrate --seed
```

**Rollback migrations**:

```bash
php artisan migrate:rollback
```

**Reset database**:

```bash
php artisan migrate:fresh --seed
```

## 📊 Seeder Data

The following seeders provide sample data:

1. **RoleSeeder**: Creates basic roles (Admin, Manager, Developer, User)
2. **TicketStatusSeeder**: Creates ticket statuses (Open, In Progress, Resolved, Closed)
3. **TicketPrioritySeeder**: Creates ticket priorities (Low, Medium, High, Critical)
4. **WorkCategorySeeder**: Creates work categories (Development, Testing, Documentation, etc.)
5. **TagSeeder**: Creates sample tags (Bug, Feature, Enhancement, etc.)
6. **SampleDataSeeder**: Creates comprehensive sample data for all models

## ⚠️ Important Notes

### 1. Database Configuration

Ensure your `.env` file is configured for MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=production_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 2. Storage Configuration

For file attachments, ensure storage is linked:

```bash
php artisan storage:link
```

### 3. Permission Package

The Spatie Permission package is required for role-based access control:

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

### 4. Sanctum Configuration

Laravel Sanctum is required for API authentication:

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

## 🔍 Troubleshooting

### Common Issues

1. **Foreign key constraint errors**: Ensure all tables are created before adding foreign keys
2. **Permission errors**: Check file permissions on storage and database directories
3. **Token authentication issues**: Verify Sanctum configuration and middleware
4. **Role assignment errors**: Ensure Spatie Permission package is properly installed

### Debug Commands

```bash
# Check migration status
php artisan migrate:status

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check user roles
php artisan tinker
>>> User::find(1)->roles;
```

## 📈 Performance Considerations

### Database Optimization

1. **Indexes**: All foreign keys and frequently queried columns are indexed
2. **Eager loading**: Use `with()` to avoid N+1 query problems
3. **Pagination**: Implement pagination for large datasets
4. **Caching**: Cache frequently accessed data

### Migration Performance

1. **Batch operations**: Use `DB::transaction()` for large data operations
2. **Chunked processing**: Process large datasets in chunks
3. **Index creation**: Create indexes after data insertion for better performance

This migration setup provides a solid foundation for the production management system while maintaining compatibility with Laravel best practices and the provided database schema.
