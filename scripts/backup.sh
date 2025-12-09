#!/bin/bash

# ERP Core Backup Script
# This script creates backups of the database and application files

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# Configuration
PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
BACKUP_DIR="$PROJECT_ROOT/backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
RETENTION_DAYS=${BACKUP_RETENTION_DAYS:-30}

# Load environment variables
if [ -f "$PROJECT_ROOT/.env.prod" ]; then
    source "$PROJECT_ROOT/.env.prod"
fi

# Logging function
log() {
    echo -e "${BLUE}[$(date +'%Y-%m-%d %H:%M:%S')] $1${NC}"
}

success() {
    echo -e "${GREEN}✓ $1${NC}"
}

error() {
    echo -e "${RED}✗ $1${NC}"
}

warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

# Create backup directory
create_backup_dir() {
    mkdir -p "$BACKUP_DIR"
    success "Backup directory created: $BACKUP_DIR"
}

# Backup database
backup_database() {
    log "Starting database backup..."

    local backup_file="$BACKUP_DIR/db_backup_$TIMESTAMP.sql"

    cd "$PROJECT_ROOT"

    # Create database backup using docker
    docker-compose -f docker-compose.prod.yml exec -T mysql mysqldump \
        -u erp_user \
        -p"$MYSQL_PASSWORD" \
        erp_core_prod > "$backup_file"

    # Compress the backup
    gzip "$backup_file"

    success "Database backup completed: ${backup_file}.gz"
}

# Backup application files
backup_files() {
    log "Starting file backup..."

    local backup_file="$BACKUP_DIR/files_backup_$TIMESTAMP.tar.gz"

    # Create file backup (excluding unnecessary directories)
    tar -czf "$backup_file" \
        --exclude='node_modules' \
        --exclude='.git' \
        --exclude='backups' \
        --exclude='*.log' \
        --exclude='storage/logs' \
        --exclude='storage/framework/cache' \
        --exclude='storage/framework/sessions' \
        --exclude='storage/framework/views' \
        -C "$PROJECT_ROOT" .

    success "File backup completed: $backup_file"
}

# Backup Redis data
backup_redis() {
    log "Starting Redis backup..."

    local backup_file="$BACKUP_DIR/redis_backup_$TIMESTAMP.rdb"

    cd "$PROJECT_ROOT"

    # Copy Redis dump file
    docker cp $(docker-compose -f docker-compose.prod.yml ps -q redis):/data/dump.rdb "$backup_file"

    success "Redis backup completed: $backup_file"
}

# Clean old backups
cleanup_old_backups() {
    log "Cleaning up old backups (older than $RETENTION_DAYS days)..."

    local deleted_count=0

    # Remove old database backups
    find "$BACKUP_DIR" -name "db_backup_*.sql.gz" -mtime +$RETENTION_DAYS -delete
    deleted_count=$((deleted_count + $?))

    # Remove old file backups
    find "$BACKUP_DIR" -name "files_backup_*.tar.gz" -mtime +$RETENTION_DAYS -delete
    deleted_count=$((deleted_count + $?))

    # Remove old Redis backups
    find "$BACKUP_DIR" -name "redis_backup_*.rdb" -mtime +$RETENTION_DAYS -delete
    deleted_count=$((deleted_count + $?))

    if [ $deleted_count -gt 0 ]; then
        success "Cleaned up old backups"
    else
        log "No old backups to clean up"
    fi
}

# Verify backups
verify_backups() {
    log "Verifying backups..."

    # Check if backup files exist and have content
    local db_backup="$BACKUP_DIR/db_backup_$TIMESTAMP.sql.gz"
    local files_backup="$BACKUP_DIR/files_backup_$TIMESTAMP.tar.gz"

    if [ -s "$db_backup" ]; then
        success "Database backup verification passed"
    else
        error "Database backup verification failed"
        return 1
    fi

    if [ -s "$files_backup" ]; then
        success "Files backup verification passed"
    else
        error "Files backup verification failed"
        return 1
    fi
}

# Send notification (if configured)
send_notification() {
    if [ -n "$SLACK_WEBHOOK_URL" ]; then
        log "Sending backup notification..."

        local message="ERP Core Backup Completed Successfully

• Database: $(ls -lh $BACKUP_DIR/db_backup_$TIMESTAMP.sql.gz | awk '{print $5}')
• Files: $(ls -lh $BACKUP_DIR/files_backup_$TIMESTAMP.tar.gz | awk '{print $5}')
• Timestamp: $TIMESTAMP
• Retention: $RETENTION_DAYS days"

        curl -X POST -H 'Content-type: application/json' \
            --data "{\"text\":\"$message\",\"channel\":\"$SLACK_CHANNEL\"}" \
            "$SLACK_WEBHOOK_URL" || warning "Failed to send Slack notification"
    fi
}

# Main backup function
main() {
    echo "========================================"
    echo "     ERP Core Backup Script"
    echo "========================================"

    create_backup_dir
    backup_database
    backup_files
    backup_redis
    verify_backups
    cleanup_old_backups
    send_notification

    echo ""
    echo "========================================"
    success "Backup completed successfully!"
    echo ""
    echo "Backup files created:"
    echo "  • Database: $BACKUP_DIR/db_backup_$TIMESTAMP.sql.gz"
    echo "  • Files: $BACKUP_DIR/files_backup_$TIMESTAMP.tar.gz"
    echo "  • Redis: $BACKUP_DIR/redis_backup_$TIMESTAMP.rdb"
    echo "========================================"
}

# Handle command line arguments
case "${1:-}" in
    "list")
        log "Listing backup files..."
        ls -la "$BACKUP_DIR"
        ;;
    "restore")
        if [ -z "$2" ]; then
            error "Please specify backup timestamp (e.g., ./backup.sh restore 20231201_143022)"
            exit 1
        fi

        log "Restoring backup from timestamp: $2"

        # This would need additional implementation for restore functionality
        warning "Restore functionality not yet implemented"
        ;;
    "cleanup")
        cleanup_old_backups
        ;;
    *)
        main
        ;;
esac