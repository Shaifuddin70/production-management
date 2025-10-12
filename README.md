# Production Management System

A comprehensive Laravel-based production management system for tracking tickets, work logs, and team collaboration. Built with Laravel 11, Sanctum authentication, and Spatie permissions.

## 🚀 Features

-   **User Management**: Role-based access control with Admin, Account Manager, Developer, Support, and Client roles
-   **Ticket System**: Complete ticket lifecycle management with status tracking, priority levels, and assignment
-   **Work Logging**: Time tracking and work log management with approval workflows
-   **File Attachments**: Support for file uploads on tickets
-   **Comments & Collaboration**: Threaded comments for ticket discussions
-   **Audit Trail**: Complete audit logging for all ticket changes
-   **API-First Design**: RESTful API with Sanctum authentication
-   **Role-Based Permissions**: Granular permissions using Spatie Laravel Permission

## 📋 Prerequisites

-   PHP 8.2 or higher
-   Composer
-   MySQL 8.0 or higher
-   Node.js and NPM (for frontend assets)

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd production-management
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=production_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Database Setup

```bash
# Create the database
mysql -u root -p -e "CREATE DATABASE production_management;"

# Run migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### 5. Storage Setup

```bash
php artisan storage:link
```

### 6. Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`.

## 🗄️ Database Schema

The system uses the following main entities:

-   **Users**: System users with role-based access
-   **Companies**: Client organizations
-   **Sites**: Websites/domains managed for clients
-   **Tickets**: Work requests and issues
-   **Work Logs**: Time tracking entries
-   **Comments**: Ticket discussions
-   **Attachments**: File uploads
-   **Tags**: Ticket categorization
-   **Audit Logs**: Change tracking

## 🔐 Authentication

The system uses Laravel Sanctum for API authentication:

### Register a User

```bash
POST /api/auth/register
```

### Login

```bash
POST /api/auth/login
```

### Get Current User

```bash
GET /api/auth/me
Authorization: Bearer {token}
```

### Logout

```bash
POST /api/auth/logout
Authorization: Bearer {token}
```

## 📚 API Endpoints

### Authentication

-   `POST /api/auth/register` - Register a new user
-   `POST /api/auth/login` - Login user
-   `GET /api/auth/me` - Get current user
-   `POST /api/auth/logout` - Logout user
-   `POST /api/auth/logout-all` - Logout from all devices

### Tickets

-   `GET /api/tickets` - List tickets
-   `POST /api/tickets` - Create ticket
-   `GET /api/tickets/{id}` - Show ticket
-   `PUT /api/tickets/{id}` - Update ticket
-   `DELETE /api/tickets/{id}` - Delete ticket
-   `GET /api/tickets/statistics` - Ticket statistics

### Work Logs

-   `GET /api/work-logs` - List work logs
-   `POST /api/work-logs` - Create work log
-   `GET /api/work-logs/{id}` - Show work log
-   `PUT /api/work-logs/{id}` - Update work log
-   `DELETE /api/work-logs/{id}` - Delete work log
-   `POST /api/work-logs/{id}/approve` - Approve work log
-   `POST /api/work-logs/{id}/reject` - Reject work log
-   `GET /api/work-logs/statistics` - Work log statistics

### Users

-   `GET /api/users` - List users
-   `POST /api/users` - Create user
-   `GET /api/users/{id}` - Show user
-   `PUT /api/users/{id}` - Update user
-   `DELETE /api/users/{id}` - Delete user
-   `GET /api/users/{id}/statistics` - User statistics
-   `GET /api/users/{id}/work-logs` - User work logs
-   `GET /api/users/{id}/tickets` - User tickets

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

## 📁 Project Structure

```
production-management/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/           # API controllers
│   │   ├── Requests/          # Form request validation
│   │   └── Resources/         # API resource transformers
│   ├── Models/                # Eloquent models
│   └── Policies/              # Authorization policies
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── routes/
│   └── api.php                # API routes
└── tests/                     # PHPUnit tests
```

## 🔧 Configuration

### Sanctum Configuration

The system is configured to use Laravel Sanctum for API authentication. Tokens are stored in the `personal_access_tokens` table.

### Permission System

Uses Spatie Laravel Permission for role-based access control:

-   **Admin**: Full system access
-   **Account Manager**: User and ticket management
-   **Developer**: Ticket and work log management
-   **Support**: Ticket management
-   **Client**: Limited ticket access

## 🚀 Deployment

### Production Checklist

1. **Environment Setup**

    ```bash
    composer install --optimize-autoloader --no-dev
    npm run production
    ```

2. **Database Configuration**

    ```bash
    php artisan migrate --force
    php artisan db:seed --force
    ```

3. **Storage Configuration**

    ```bash
    php artisan storage:link
    ```

4. **Cache Configuration**
    ```bash
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    ```

### VPS Deployment

1. **Server Requirements**

    - PHP 8.2+
    - MySQL 8.0+
    - Nginx/Apache
    - Composer
    - Node.js (for asset compilation)

2. **Installation Steps**

    ```bash
    # Clone repository
    git clone <repository-url> /var/www/production-management
    cd /var/www/production-management

    # Install dependencies
    composer install --optimize-autoloader --no-dev
    npm install && npm run production

    # Configure environment
    cp .env.example .env
    # Edit .env with production values

    # Set permissions
    chown -R www-data:www-data /var/www/production-management
    chmod -R 755 /var/www/production-management

    # Run migrations
    php artisan migrate --force
    php artisan db:seed --force
    ```

## 📖 Usage Examples

### Creating a Ticket

```bash
curl -X POST http://localhost:8000/api/tickets \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "domain_id": 1,
    "subject": "Website not loading",
    "assigned_to_id": 2,
    "priority_id": 2,
    "tags": [1, 2]
  }'
```

### Creating a Work Log

```bash
curl -X POST http://localhost:8000/api/work-logs \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "ticket_id": 1,
    "site_id": 1,
    "ticket_desc": "Fixed database connection issue",
    "work_time_minutes": 120,
    "work_date": "2024-01-15",
    "ticket_cat": "Bug Fix",
    "category_id": 1,
    "comment": "Resolved connection timeout issues"
  }'
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License.

## 🆘 Support

For support and questions:

-   Create an issue in the repository
-   Check the documentation
-   Review the API endpoints

## 🔄 Changelog

### Version 1.0.0

-   Initial release
-   Complete ticket management system
-   Work log tracking
-   Role-based permissions
-   API authentication
-   File attachments
-   Audit logging
