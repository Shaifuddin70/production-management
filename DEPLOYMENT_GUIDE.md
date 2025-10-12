# Deployment Guide

This guide provides step-by-step instructions for deploying the Laravel Production Management System to a VPS (Virtual Private Server) or cloud hosting environment.

## 🚀 Prerequisites

### Server Requirements

-   **PHP**: 8.1 or higher
-   **MySQL**: 5.7 or higher (or MariaDB 10.2+)
-   **Web Server**: Nginx or Apache
-   **Composer**: Latest version
-   **Node.js**: 16+ (for asset compilation)
-   **SSL Certificate**: Let's Encrypt or commercial certificate

### PHP Extensions Required

```bash
# Check if extensions are installed
php -m | grep -E "(openssl|pdo|mbstring|tokenizer|xml|ctype|json|bcmath|fileinfo|gd|curl|zip)"
```

Required extensions:

-   `openssl`
-   `pdo`
-   `pdo_mysql`
-   `mbstring`
-   `tokenizer`
-   `xml`
-   `ctype`
-   `json`
-   `bcmath`
-   `fileinfo`
-   `gd`
-   `curl`
-   `zip`

## 📋 Deployment Steps

### 1. Server Setup

#### Update System Packages

```bash
# Ubuntu/Debian
sudo apt update && sudo apt upgrade -y

# CentOS/RHEL
sudo yum update -y
```

#### Install Required Software

```bash
# Ubuntu/Debian
sudo apt install -y nginx mysql-server php8.1-fpm php8.1-mysql php8.1-xml php8.1-gd php8.1-curl php8.1-zip php8.1-mbstring php8.1-bcmath php8.1-tokenizer php8.1-fileinfo composer nodejs npm

# CentOS/RHEL
sudo yum install -y nginx mysql-server php-fpm php-mysql php-xml php-gd php-curl php-zip php-mbstring php-bcmath composer nodejs npm
```

### 2. Database Setup

#### Create Database and User

```sql
-- Connect to MySQL as root
mysql -u root -p

-- Create database
CREATE DATABASE production_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user
CREATE USER 'pm_user'@'localhost' IDENTIFIED BY 'strong_password_here';

-- Grant privileges
GRANT ALL PRIVILEGES ON production_management.* TO 'pm_user'@'localhost';
FLUSH PRIVILEGES;

-- Exit MySQL
EXIT;
```

### 3. Application Deployment

#### Clone Repository

```bash
# Navigate to web root
cd /var/www/html

# Clone repository
git clone https://github.com/your-username/production-management.git

# Set ownership
sudo chown -R www-data:www-data production-management
sudo chmod -R 755 production-management
```

#### Install Dependencies

```bash
cd production-management

# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node.js dependencies
npm install

# Build assets
npm run build
```

#### Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Edit environment file
nano .env
```

#### Update .env Configuration

```env
APP_NAME="Production Management"
APP_ENV=production
APP_KEY=base64:your_generated_key_here
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=production_management
DB_USERNAME=pm_user
DB_PASSWORD=strong_password_here

# Cache Configuration
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

# Redis Configuration
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Database Migration and Seeding

#### Run Migrations

```bash
# Run database migrations
php artisan migrate --force

# Seed initial data
php artisan db:seed --force
```

#### Create Storage Link

```bash
# Create symbolic link for storage
php artisan storage:link
```

### 5. Web Server Configuration

#### Nginx Configuration

Create `/etc/nginx/sites-available/production-management`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/html/production-management/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### Enable Site

```bash
# Enable site
sudo ln -s /etc/nginx/sites-available/production-management /etc/nginx/sites-enabled/

# Test configuration
sudo nginx -t

# Restart Nginx
sudo systemctl restart nginx
```

### 6. SSL Certificate Setup

#### Install Certbot

```bash
# Ubuntu/Debian
sudo apt install certbot python3-certbot-nginx

# CentOS/RHEL
sudo yum install certbot python3-certbot-nginx
```

#### Obtain SSL Certificate

```bash
# Get certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Test renewal
sudo certbot renew --dry-run
```

### 7. Application Optimization

#### Cache Configuration

```bash
# Clear and cache configuration
php artisan config:cache

# Clear and cache routes
php artisan route:cache

# Clear and cache views
php artisan view:cache

# Clear and cache events
php artisan event:cache
```

#### Set Permissions

```bash
# Set proper permissions
sudo chown -R www-data:www-data /var/www/html/production-management
sudo chmod -R 755 /var/www/html/production-management
sudo chmod -R 775 /var/www/html/production-management/storage
sudo chmod -R 775 /var/www/html/production-management/bootstrap/cache
```

### 8. Queue Worker Setup

#### Create Queue Worker Service

Create `/etc/systemd/system/production-management-worker.service`:

```ini
[Unit]
Description=Production Management Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/html/production-management/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

#### Enable and Start Service

```bash
# Enable service
sudo systemctl enable production-management-worker

# Start service
sudo systemctl start production-management-worker

# Check status
sudo systemctl status production-management-worker
```

### 9. Monitoring and Logging

#### Set Up Log Rotation

Create `/etc/logrotate.d/production-management`:

```
/var/www/html/production-management/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
```

#### Monitor Application

```bash
# Check application logs
tail -f /var/www/html/production-management/storage/logs/laravel.log

# Check Nginx logs
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# Check system resources
htop
df -h
free -h
```

### 10. Backup Strategy

#### Database Backup Script

Create `/usr/local/bin/backup-production-management.sh`:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/backups/production-management"
DB_NAME="production_management"
DB_USER="pm_user"
DB_PASS="strong_password_here"

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_backup_$DATE.sql

# Backup application files
tar -czf $BACKUP_DIR/app_backup_$DATE.tar.gz /var/www/html/production-management

# Keep only last 7 days of backups
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete

echo "Backup completed: $DATE"
```

#### Make Script Executable

```bash
sudo chmod +x /usr/local/bin/backup-production-management.sh
```

#### Set Up Cron Job

```bash
# Edit crontab
sudo crontab -e

# Add daily backup at 2 AM
0 2 * * * /usr/local/bin/backup-production-management.sh
```

## 🔧 Troubleshooting

### Common Issues

#### 1. Permission Errors

```bash
# Fix storage permissions
sudo chown -R www-data:www-data /var/www/html/production-management/storage
sudo chmod -R 775 /var/www/html/production-management/storage
```

#### 2. Database Connection Issues

```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

#### 3. Cache Issues

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### 4. Queue Worker Issues

```bash
# Restart queue worker
sudo systemctl restart production-management-worker

# Check queue status
php artisan queue:work --once
```

#### 5. SSL Certificate Issues

```bash
# Check certificate status
sudo certbot certificates

# Renew certificate
sudo certbot renew
```

### Performance Optimization

#### 1. Enable OPcache

Edit `/etc/php/8.1/fpm/php.ini`:

```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

#### 2. Configure Redis

Edit `/etc/redis/redis.conf`:

```ini
maxmemory 256mb
maxmemory-policy allkeys-lru
```

#### 3. Database Optimization

```sql
-- Optimize tables
OPTIMIZE TABLE users, tickets, work_log, ticket_comments, ticket_attachments;

-- Check table status
SHOW TABLE STATUS;
```

## 📊 Monitoring

### Application Monitoring

-   **Laravel Telescope**: For debugging and monitoring
-   **Laravel Horizon**: For queue monitoring
-   **New Relic**: For performance monitoring
-   **Sentry**: For error tracking

### Server Monitoring

-   **htop**: System resource monitoring
-   **iotop**: I/O monitoring
-   **netstat**: Network monitoring
-   **df**: Disk space monitoring

## 🔒 Security Considerations

### 1. Firewall Configuration

```bash
# Enable UFW firewall
sudo ufw enable

# Allow SSH
sudo ufw allow ssh

# Allow HTTP/HTTPS
sudo ufw allow 80
sudo ufw allow 443

# Check status
sudo ufw status
```

### 2. Database Security

```sql
-- Remove test databases
DROP DATABASE IF EXISTS test;

-- Remove anonymous users
DELETE FROM mysql.user WHERE User='';

-- Remove root remote access
DELETE FROM mysql.user WHERE User='root' AND Host NOT IN ('localhost', '127.0.0.1', '::1');

-- Flush privileges
FLUSH PRIVILEGES;
```

### 3. Application Security

```bash
# Set secure file permissions
sudo chmod 600 /var/www/html/production-management/.env
sudo chmod 644 /var/www/html/production-management/public/index.php
```

## 🚀 Deployment Checklist

-   [ ] Server requirements met
-   [ ] Database created and configured
-   [ ] Application deployed and configured
-   [ ] Environment variables set
-   [ ] Database migrations run
-   [ ] Storage link created
-   [ ] Web server configured
-   [ ] SSL certificate installed
-   [ ] Application optimized
-   [ ] Queue worker running
-   [ ] Backup strategy implemented
-   [ ] Monitoring configured
-   [ ] Security measures applied
-   [ ] Performance optimized
-   [ ] Testing completed

## 📞 Support

For deployment issues or questions:

1. Check the troubleshooting section above
2. Review Laravel documentation
3. Check server logs for errors
4. Verify all requirements are met
5. Test each component individually

This deployment guide provides a comprehensive approach to deploying the Laravel Production Management System in a production environment with proper security, monitoring, and backup strategies.
