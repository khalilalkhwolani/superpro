# ERP Core Production Scripts

This directory contains scripts for managing the ERP Core production environment.

## Scripts Overview

### deploy.sh
Main deployment script that handles the complete production deployment process.

**Usage:**
```bash
# Full deployment
./deploy.sh

# Stop application
./deploy.sh stop

# Restart application
./deploy.sh restart

# View logs
./deploy.sh logs

# Check status
./deploy.sh status
```

**Features:**
- Environment validation
- Frontend build
- Docker container deployment
- Database migrations
- SSL setup
- Health checks
- Post-deployment optimization

### backup.sh
Automated backup script for database and application files.

**Usage:**
```bash
# Create backup
./backup.sh

# List backups
./backup.sh list

# Clean old backups
./backup.sh cleanup

# Restore backup (not yet implemented)
./backup.sh restore TIMESTAMP
```

**Features:**
- Database backup (MySQL dump)
- Application files backup
- Redis data backup
- Automatic compression
- Retention policy management
- Slack notifications (if configured)

### monitor.sh
System monitoring and health check script.

**Usage:**
```bash
# Run monitoring checks
./monitor.sh

# Continuous monitoring
./monitor.sh continuous

# Send success alerts
./monitor.sh alert-success
```

**Features:**
- Docker container status checks
- Application health checks
- System resource monitoring (CPU, memory, disk)
- Database connection monitoring
- Queue status monitoring
- Slack alerts for issues

## Configuration

### Environment Variables
Configure the following in `.env.prod`:

```bash
# Application
APP_KEY=your_generated_app_key
MYSQL_ROOT_PASSWORD=strong_root_password
MYSQL_PASSWORD=strong_user_password
DOMAIN=erp.yourdomain.com

# Monitoring
SLACK_WEBHOOK_URL=https://hooks.slack.com/services/YOUR/SLACK/WEBHOOK
SLACK_CHANNEL=erp-alerts

# Thresholds
CPU_THRESHOLD=80
MEMORY_THRESHOLD=90
DISK_THRESHOLD=85

# Backup
BACKUP_RETENTION_DAYS=30
```

### Cron Jobs
Set up the following cron jobs for automated maintenance:

```bash
# Daily backup at 2 AM
0 2 * * * /path/to/project/scripts/backup.sh

# System monitoring every 5 minutes
*/5 * * * * /path/to/project/scripts/monitor.sh

# Log rotation weekly
0 3 * * 0 /path/to/project/scripts/deploy.sh logs | logrotate
```

## Directory Structure

```
scripts/
├── deploy.sh      # Main deployment script
├── backup.sh      # Backup management script
├── monitor.sh     # Monitoring and alerting script
└── README.md      # This file
```

## Security Notes

- Store scripts in a secure location with proper permissions
- Use strong passwords for database and Redis
- Configure firewall rules to restrict access
- Regularly update SSL certificates
- Monitor logs for security issues
- Use environment variables for sensitive data

## Troubleshooting

### Common Issues

1. **Permission denied**: Ensure scripts are executable and user has Docker permissions
2. **Container fails to start**: Check logs with `./deploy.sh logs`
3. **Database connection fails**: Verify environment variables and network connectivity
4. **SSL certificate errors**: Check certificate files and nginx configuration
5. **Backup fails**: Ensure sufficient disk space and proper permissions

### Debug Mode

Enable debug logging by setting:
```bash
export DEBUG=true
```

### Emergency Commands

```bash
# Force stop all containers
docker-compose -f docker-compose.prod.yml down --remove-orphans

# Clean up Docker resources
docker system prune -f

# View detailed logs
docker-compose -f docker-compose.prod.yml logs -f --tail=100
```

## Support

For issues or questions:
1. Check the logs in `logs/` directory
2. Review Docker container logs
3. Verify environment configuration
4. Check system resources
5. Review the main ERP Core documentation