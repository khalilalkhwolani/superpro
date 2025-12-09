# ERP Core - Deployment & Maintenance Guide

## Deployment Guide

### Prerequisites

#### System Requirements
- **Operating System**: Ubuntu 20.04 LTS or CentOS 7+
- **Web Server**: Nginx 1.18+ or Apache 2.4+
- **PHP**: 8.2+ with required extensions
- **Database**: MySQL 8.0+ or MariaDB 10.6+
- **Redis**: 6.0+ (for caching and queues)
- **Node.js**: 18+ (for frontend assets)

#### PHP Extensions
```bash
php8.2-cli php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd php8.2-intl php8.2-bcmath
```

#### Server Specifications
- **CPU**: 4+ cores
- **RAM**: 8GB+ (16GB recommended for production)
- **Storage**: 50GB+ SSD
- **Network**: 100Mbps+ connection

### Environment Setup

#### 1. Server Preparation

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y nginx mysql-server redis-server php8.2-fpm php8.2-cli \
    php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip \
    php8.2-gd php8.2-intl php8.2-bcmath composer nodejs npm

# Install PM2 for process management
sudo npm install -g pm2
```

#### 2. Database Setup

```bash
# Create database and user
sudo mysql -u root -p

CREATE DATABASE erp_core CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'erp_user'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT ALL PRIVILEGES ON erp_core.* TO 'erp_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 3. Application Deployment

```bash
# Clone repository
cd /var/www
sudo git clone https://github.com/your-org/erp-core.git
cd erp-core

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies and build assets
npm install
npm run build

# Set proper permissions
sudo chown -R www-data:www-data /var/www/erp-core
sudo chmod -R 755 /var/www/erp-core
sudo chmod -R 775 /var/www/erp-core/storage
sudo chmod -R 775 /var/www/erp-core/bootstrap/cache
```

#### 4. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure environment variables
nano .env
```

**Required .env settings:**
```env
APP_NAME="ERP Core"
APP_ENV=production
APP_KEY=base64:generated_key_here
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_core
DB_USERNAME=erp_user
DB_PASSWORD=your_secure_password

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@domain.com
MAIL_FROM_NAME="${APP_NAME}"
```

#### 5. Database Migration and Seeding

```bash
# Run migrations
php artisan migrate --force

# Seed initial data
php artisan db:seed --force

# Create storage link
php artisan storage:link

# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 6. Web Server Configuration

**Nginx Configuration** (`/etc/nginx/sites-available/erp-core`):

```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/erp-core/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;

    index index.php index.html index.htm index.nginx-debian.html;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Cache static assets
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;
}
```

**Enable site and SSL:**

```bash
# Enable site
sudo ln -s /etc/nginx/sites-available/erp-core /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx

# Install Certbot for SSL
sudo apt install snapd
sudo snap install core; sudo snap refresh core
sudo snap install --classic certbot
sudo ln -s /snap/bin/certbot /usr/bin/certbot

# Get SSL certificate
sudo certbot --nginx -d your-domain.com -d www.your-domain.com
```

#### 7. Queue Worker Setup

```bash
# Create queue worker service
sudo nano /etc/systemd/system/erp-queue.service

[Unit]
Description=ERP Core Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
WorkingDirectory=/var/www/erp-core
ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --max-jobs=1000
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target

# Enable and start service
sudo systemctl enable erp-queue
sudo systemctl start erp-queue
```

#### 8. Monitoring Setup

```bash
# Install monitoring tools
sudo apt install htop iotop sysstat

# Setup log rotation
sudo nano /etc/logrotate.d/erp-core

/var/www/erp-core/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
    postrotate
        /usr/bin/php /var/www/erp-core/artisan cache:clear > /dev/null 2>&1
    endscript
}
```

### Production Checklist

- [ ] Environment variables configured
- [ ] SSL certificate installed
- [ ] Database migrated and seeded
- [ ] File permissions set correctly
- [ ] Queue workers running
- [ ] Caching enabled
- [ ] Monitoring tools installed
- [ ] Backup strategy implemented
- [ ] Firewall configured
- [ ] Fail2ban installed

## Maintenance Procedures

### Daily Maintenance

#### 1. Monitor System Health

```bash
# Check system resources
htop
df -h
free -h

# Check application logs
tail -f /var/www/erp-core/storage/logs/laravel.log

# Check queue status
php artisan queue:status

# Check database connections
php artisan tinker
> DB::select('SHOW PROCESSLIST');
```

#### 2. Clear Application Cache (if needed)

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Weekly Maintenance

#### 1. Database Optimization

```bash
# Analyze slow queries
php artisan tinker
> DB::select('SELECT * FROM information_schema.processlist WHERE time > 10');

# Optimize tables
mysql -u erp_user -p erp_core -e "OPTIMIZE TABLE sales_invoices, inventory, journal_entries;"

# Check index usage
mysql -u erp_user -p erp_core -e "SHOW INDEX FROM sales_invoices;"
```

#### 2. Update Dependencies

```bash
# Update PHP dependencies
composer update --no-dev

# Update Node.js dependencies
npm update
npm run build

# Clear and rebuild caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 3. Security Updates

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Update PHP and extensions
sudo apt install --only-upgrade php*

# Restart services
sudo systemctl restart nginx
sudo systemctl restart php8.2-fpm
sudo systemctl restart erp-queue
```

### Monthly Maintenance

#### 1. Backup Verification

```bash
# Test backup restoration
# (Assuming automated backups are in place)
ls -la /backup/directory/
```

#### 2. Performance Review

```bash
# Check response times
curl -w "@curl-format.txt" -o /dev/null -s "https://your-domain.com/api/health"

# Review error logs
grep "ERROR" /var/www/erp-core/storage/logs/laravel.log | tail -20

# Check queue performance
php artisan queue:monitor
```

#### 3. Storage Cleanup

```bash
# Clean old log files
find /var/www/erp-core/storage/logs -name "*.log" -mtime +30 -delete

# Clean temporary files
php artisan storage:clean

# Optimize database
php artisan db:monitor
```

### Quarterly Maintenance

#### 1. Major Updates

```bash
# Update Laravel framework
composer update laravel/framework

# Test application thoroughly
php artisan test

# Deploy updates
php artisan down
# Deploy code changes
php artisan up
```

#### 2. Security Audit

```bash
# Check file permissions
find /var/www/erp-core -type f -exec ls -l {} \; | grep -v www-data

# Review user access
php artisan tinker
> App\Models\User::with('roles')->get();

# Check for security vulnerabilities
composer audit
npm audit
```

### Emergency Procedures

#### System Down

1. **Check services status:**
   ```bash
   sudo systemctl status nginx
   sudo systemctl status php8.2-fpm
   sudo systemctl status mysql
   sudo systemctl status redis
   sudo systemctl status erp-queue
   ```

2. **Restart services:**
   ```bash
   sudo systemctl restart nginx php8.2-fpm mysql redis erp-queue
   ```

3. **Check application health:**
   ```bash
   curl -f https://your-domain.com/api/health
   ```

#### Database Issues

1. **Check database connectivity:**
   ```bash
   php artisan tinker
   > DB::connection()->getPdo();
   ```

2. **Repair tables if needed:**
   ```bash
   mysql -u erp_user -p erp_core -e "REPAIR TABLE sales_invoices, inventory, journal_entries;"
   ```

3. **Restore from backup if necessary**

#### High Load Issues

1. **Monitor resources:**
   ```bash
   htop
   iotop
   ```

2. **Check slow queries:**
   ```bash
   php artisan tinker
   > DB::select('SHOW PROCESSLIST');
   ```

3. **Scale resources or optimize queries**

### Backup Strategy

#### Automated Backups

```bash
# Database backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u erp_user -p'your_password' erp_core > /backup/db_backup_$DATE.sql

# File backup
tar -czf /backup/files_backup_$DATE.tar.gz /var/www/erp-core/storage

# Keep only last 30 days
find /backup -name "*.sql" -mtime +30 -delete
find /backup -name "*.tar.gz" -mtime +30 -delete
```

#### Backup Verification

```bash
# Test database backup
mysql -u erp_user -p'your_password' -e "CREATE DATABASE test_restore;"
mysql -u erp_user -p'your_password' test_restore < /backup/latest_backup.sql
mysql -u erp_user -p'your_password' -e "DROP DATABASE test_restore;"

# Test file backup
tar -tzf /backup/latest_files.tar.gz | head -10
```

### Monitoring and Alerting

#### Key Metrics to Monitor

1. **Application Performance:**
   - Response times (<500ms target)
   - Error rates (<1%)
   - Throughput (requests/second)

2. **System Resources:**
   - CPU usage (<80%)
   - Memory usage (<90%)
   - Disk space (>20% free)

3. **Database:**
   - Connection count
   - Slow queries
   - Lock waits

4. **Queues:**
   - Queue length
   - Processing rate
   - Failed jobs

#### Alert Configuration

```bash
# Example monitoring script
#!/bin/bash

# Check application health
if ! curl -f -s https://your-domain.com/api/health > /dev/null; then
    echo "Application is down!" | mail -s "ERP Alert: Application Down" admin@yourcompany.com
fi

# Check disk space
DISK_USAGE=$(df / | tail -1 | awk '{print $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 90 ]; then
    echo "Disk usage is ${DISK_USAGE}%" | mail -s "ERP Alert: High Disk Usage" admin@yourcompany.com
fi

# Check queue status
QUEUE_SIZE=$(php artisan queue:status | grep -o '[0-9]\+')
if [ $QUEUE_SIZE -gt 1000 ]; then
    echo "Queue size is ${QUEUE_SIZE}" | mail -s "ERP Alert: Large Queue" admin@yourcompany.com
fi
```

### Scaling Guide

#### Horizontal Scaling

1. **Load Balancer Setup:**
   ```nginx
   upstream erp_backend {
       server 192.168.1.10:80;
       server 192.168.1.11:80;
       server 192.168.1.12:80;
   }

   server {
       listen 80;
       server_name your-domain.com;
       location / {
           proxy_pass http://erp_backend;
           proxy_set_header Host $host;
           proxy_set_header X-Real-IP $remote_addr;
       }
   }
   ```

2. **Database Read Replicas:**
   ```env
   DB_CONNECTION_READ=mysql
   DB_HOST_READ=192.168.1.20
   ```

3. **Redis Cluster:**
   ```env
   REDIS_CLUSTER=redis
   REDIS_SERVERS=tcp://192.168.1.30:6379,tcp://192.168.1.31:6379
   ```

#### Vertical Scaling

1. **Increase server resources**
2. **Optimize PHP configuration**
3. **Tune MySQL settings**
4. **Implement advanced caching**

### Troubleshooting Guide

#### Common Issues and Solutions

1. **Slow Performance:**
   - Check database indexes
   - Review slow query logs
   - Optimize caching strategy
   - Scale server resources

2. **Memory Issues:**
   - Increase PHP memory limit
   - Optimize queries to use less memory
   - Implement pagination for large datasets

3. **Queue Backlog:**
   - Increase worker processes
   - Optimize job processing
   - Implement job prioritization

4. **Database Connection Issues:**
   - Check connection limits
   - Optimize connection pooling
   - Review database server configuration

#### Debug Commands

```bash
# Debug application
php artisan tinker

# Check routes
php artisan route:list

# Clear all caches
php artisan optimize:clear

# Run diagnostics
php artisan about
```

This comprehensive guide ensures reliable deployment and maintenance of the ERP Core system in production environments.