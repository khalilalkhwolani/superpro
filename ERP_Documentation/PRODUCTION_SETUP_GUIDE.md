# ERP Core Production Setup Guide

This comprehensive guide walks you through setting up the ERP Core application for production deployment.

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Environment Setup](#environment-setup)
3. [SSL Certificate Configuration](#ssl-certificate-configuration)
4. [Application Deployment](#application-deployment)
5. [Database Setup](#database-setup)
6. [Monitoring & Maintenance](#monitoring--maintenance)
7. [Security Hardening](#security-hardening)
8. [Backup & Recovery](#backup--recovery)
9. [Troubleshooting](#troubleshooting)


## Prerequisites

### System Requirements

- **Operating System**: Ubuntu 20.04 LTS or CentOS 7+
- **CPU**: 4+ cores (8+ recommended)
- **RAM**: 8GB+ (16GB recommended)
- **Storage**: 50GB+ SSD
- **Network**: 100Mbps+ connection

### Software Requirements

- Docker 20.10+
- Docker Compose 2.0+
- Git
- curl/wget
- OpenSSL

### Domain & DNS

- Registered domain name
- DNS A records pointing to your server IP:
  - `erp.yourdomain.com`
  - `api.erp.yourdomain.com` (optional)

## Environment Setup

### 1. Server Preparation

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y docker.io docker-compose git curl wget openssl

# Start and enable Docker
sudo systemctl start docker
sudo systemctl enable docker

# Add user to docker group (optional)
sudo usermod -aG docker $USER
```

### 2. Clone Repository

```bash
cd /opt
sudo git clone https://github.com/your-org/erp-core.git
sudo chown -R $USER:$USER erp-core
cd erp-core
```

### 3. Configure Environment

```bash
# Copy environment template
cp .env.prod .env.production

# Edit with your settings
nano .env.prod
```

**Required environment variables:**

```env
# Application
APP_KEY=base64:YOUR_GENERATED_APP_KEY
DOMAIN=erp.yourdomain.com

# Database
MYSQL_ROOT_PASSWORD=your_strong_root_password
MYSQL_PASSWORD=your_strong_user_password

# Email (optional)
SMTP_HOST=smtp.yourdomain.com
SMTP_USERNAME=noreply@yourdomain.com
SMTP_PASSWORD=your_email_password

# Monitoring (optional)
SLACK_WEBHOOK_URL=https://hooks.slack.com/services/YOUR/SLACK/WEBHOOK
```

### 4. Generate Application Key

```bash
# Generate Laravel application key
cd backend
php artisan key:generate
# Copy the generated key to APP_KEY in .env.prod
```

## SSL Certificate Configuration

### Option 1: Let's Encrypt (Recommended for Production)

```bash
# Run SSL setup script
./scripts/setup-ssl.sh letsencrypt
```

### Option 2: Self-Signed (For Testing Only)

```bash
# Generate self-signed certificate
./scripts/setup-ssl.sh self-signed
```

**Note**: Self-signed certificates will show browser warnings. Use Let's Encrypt for production.

## Application Deployment

### Automated Deployment

```bash
# Run the deployment script
./scripts/deploy.sh
```

This script will:
- Validate environment configuration
- Build the frontend application
- Start all Docker containers
- Run database migrations
- Perform health checks

### Manual Deployment Steps

If you prefer manual deployment:

```bash
# 1. Build frontend
cd Frontend
./build-prod.sh

# 2. Start services
docker-compose -f docker-compose.prod.yml up -d

# 3. Run migrations
docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force

# 4. Seed database (optional)
docker-compose -f docker-compose.prod.yml exec app php artisan db:seed --force
```

### Verify Deployment

```bash
# Check container status
./scripts/deploy.sh status

# View logs
./scripts/deploy.sh logs

# Test application
curl -k https://erp.yourdomain.com/api/health
```

## Database Setup

### Production Database Configuration

The MySQL container is pre-configured with production settings:

- **Database**: `erp_core_prod`
- **User**: `erp_user`
- **Performance optimizations**: Enabled
- **Binary logging**: Enabled for replication
- **Backups**: Automated daily

### Database Maintenance

```bash
# Access database
docker-compose -f docker-compose.prod.yml exec mysql mysql -u erp_user -p erp_core_prod

# Check connections
docker-compose -f docker-compose.prod.yml exec mysql mysql -u erp_user -p -e "SHOW PROCESSLIST;"

# Optimize tables
docker-compose -f docker-compose.prod.yml exec mysql mysql -u erp_user -p erp_core_prod -e "OPTIMIZE TABLE sales_invoices, inventory, journal_entries;"
```

## Monitoring & Maintenance

### Automated Monitoring

```bash
# Run system monitoring
./scripts/monitor.sh

# Continuous monitoring
./scripts/monitor.sh continuous
```

### Setup Cron Jobs

```bash
# Edit crontab
crontab -e

# Add these lines:
# Daily backup at 2 AM
0 2 * * * /opt/erp-core/scripts/backup.sh

# System monitoring every 5 minutes
*/5 * * * * /opt/erp-core/scripts/monitor.sh

# SSL certificate renewal (weekly)
0 12 * * 1 /opt/erp-core/scripts/setup-ssl.sh renew
```

### Log Management

```bash
# View application logs
./scripts/deploy.sh logs

# View monitoring logs
tail -f logs/monitor_$(date +%Y%m%d).log

# Laravel logs
docker-compose -f docker-compose.prod.yml exec app tail -f storage/logs/laravel.log
```

## Security Hardening

### 1. Firewall Configuration

```bash
# Install UFW
sudo apt install ufw

# Allow SSH, HTTP, HTTPS
sudo ufw allow ssh
sudo ufw allow 80
sudo ufw allow 443

# Enable firewall
sudo ufw enable
```

### 2. Fail2Ban Setup

```bash
# Install Fail2Ban
sudo apt install fail2ban

# Configure for nginx
sudo cp /etc/fail2ban/jail.conf /etc/fail2ban/jail.local
sudo nano /etc/fail2ban/jail.local

# Add nginx configuration:
[nginx-http-auth]
enabled = true

[nginx-noscript]
enabled = true

[nginx-badbots]
enabled = true

[nginx-noproxy]
enabled = true

# Restart Fail2Ban
sudo systemctl restart fail2ban
```

### 3. Security Headers

Security headers are pre-configured in nginx:

- `X-Frame-Options`: Prevents clickjacking
- `X-Content-Type-Options`: Prevents MIME sniffing
- `X-XSS-Protection`: Enables XSS filtering
- `Strict-Transport-Security`: Enforces HTTPS
- `Content-Security-Policy`: Prevents XSS attacks

### 4. File Permissions

```bash
# Set proper permissions
sudo chown -R www-data:www-data /opt/erp-core
sudo chmod -R 755 /opt/erp-core/storage
sudo chmod -R 755 /opt/erp-core/bootstrap/cache

# Secure SSL certificates
sudo chmod 600 ssl/erp-core.key
sudo chmod 644 ssl/erp-core.crt
```

## Backup & Recovery

### Automated Backups

```bash
# Run backup
./scripts/backup.sh

# List backups
./scripts/backup.sh list

# Cleanup old backups
./scripts/backup.sh cleanup
```

### Manual Backup

```bash
# Database backup
docker-compose -f docker-compose.prod.yml exec mysql mysqldump -u erp_user -p erp_core_prod > backup_$(date +%Y%m%d).sql

# File backup
tar -czf files_backup_$(date +%Y%m%d).tar.gz \
    --exclude='node_modules' \
    --exclude='.git' \
    --exclude='backups' \
    storage/ \
    Frontend/dist/
```

### Restore from Backup

```bash
# Stop application
./scripts/deploy.sh stop

# Restore database
docker-compose -f docker-compose.prod.yml exec -T mysql mysql -u erp_user -p erp_core_prod < backup_file.sql

# Restore files
tar -xzf files_backup.tar.gz

# Start application
./scripts/deploy.sh restart
```

## Troubleshooting

### Common Issues

#### Application Won't Start

```bash
# Check container status
docker-compose -f docker-compose.prod.yml ps

# View logs
docker-compose -f docker-compose.prod.yml logs app

# Check environment variables
docker-compose -f docker-compose.prod.yml exec app env
```

#### Database Connection Issues

```bash
# Test database connection
docker-compose -f docker-compose.prod.yml exec app php artisan tinker
> DB::connection()->getPdo();

# Check database logs
docker-compose -f docker-compose.prod.yml logs mysql
```

#### SSL Certificate Problems

```bash
# Validate certificate
./scripts/setup-ssl.sh validate

# Check nginx configuration
docker-compose -f docker-compose.prod.yml exec nginx nginx -t

# Reload nginx
docker-compose -f docker-compose.prod.yml exec nginx nginx -s reload
```

#### High Resource Usage

```bash
# Monitor resources
./scripts/monitor.sh

# Check running processes
docker-compose -f docker-compose.prod.yml exec app htop

# Optimize database
docker-compose -f docker-compose.prod.yml exec mysql mysql -u erp_user -p erp_core_prod -e "OPTIMIZE TABLE sales_invoices, inventory, journal_entries;"
```

### Performance Optimization

#### Database Optimization

```bash
# Analyze slow queries
docker-compose -f docker-compose.prod.yml exec app php artisan tinker
> DB::select('SHOW PROCESSLIST');

# Add indexes if needed
docker-compose -f docker-compose.prod.yml exec app php artisan tinker
> Schema::table('sales_invoices', function($table) { $table->index('created_at'); });
```

#### Cache Optimization

```bash
# Clear all caches
docker-compose -f docker-compose.prod.yml exec app php artisan optimize:clear

# Cache configuration
docker-compose -f docker-compose.prod.yml exec app php artisan config:cache
docker-compose -f docker-compose.prod.yml exec app php artisan route:cache
docker-compose -f docker-compose.prod.yml exec app php artisan view:cache
```

### Emergency Procedures

#### System Down

1. Check service status:
   ```bash
   ./scripts/deploy.sh status
   ```

2. Restart services:
   ```bash
   ./scripts/deploy.sh restart
   ```

3. Check logs for errors:
   ```bash
   ./scripts/deploy.sh logs
   ```

#### Data Loss

1. Stop the application:
   ```bash
   ./scripts/deploy.sh stop
   ```

2. Restore from backup:
   ```bash
   ./scripts/backup.sh restore TIMESTAMP
   ```

3. Verify data integrity:
   ```bash
   docker-compose -f docker-compose.prod.yml exec app php artisan tinker
   > App\Models\User::count();
   ```

## Support

For additional support:

1. Check the logs in `logs/` directory
2. Review Docker container logs
3. Verify environment configuration
4. Check system resources
5. Review the ERP Core documentation

## Checklist

### Pre-Deployment
- [ ] Server meets system requirements
- [ ] Domain DNS configured
- [ ] SSL certificates obtained
- [ ] Environment variables configured
- [ ] Application key generated

### Post-Deployment
- [ ] Application accessible via HTTPS
- [ ] Database migrations completed
- [ ] Admin user created
- [ ] Monitoring alerts configured
- [ ] Backup schedule active
- [ ] SSL certificates auto-renewing

### Maintenance
- [ ] Daily backups running
- [ ] System monitoring active
- [ ] Logs rotating properly
- [ ] Security updates applied
- [ ] Performance metrics reviewed weekly

---

**Congratulations!** Your ERP Core application is now running in production. Monitor the system regularly and follow the maintenance procedures to ensure optimal performance.