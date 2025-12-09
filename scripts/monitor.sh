#!/bin/bash

# ERP Core Monitoring Script
# This script monitors system health and sends alerts

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# Configuration
PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
LOG_FILE="$PROJECT_ROOT/logs/monitor_$(date +%Y%m%d).log"

# Load environment variables
if [ -f "$PROJECT_ROOT/.env.prod" ]; then
    source "$PROJECT_ROOT/.env.prod"
fi

# Thresholds
CPU_THRESHOLD=${CPU_THRESHOLD:-80}
MEMORY_THRESHOLD=${MEMORY_THRESHOLD:-90}
DISK_THRESHOLD=${DISK_THRESHOLD:-85}

# Logging function
log() {
    echo -e "${BLUE}[$(date +'%Y-%m-%d %H:%M:%S')] $1${NC}"
    echo "[$(date +'%Y-%m-%d %H:%M:%S')] $1" >> "$LOG_FILE"
}

success() {
    echo -e "${GREEN}✓ $1${NC}"
    echo "[$(date +'%Y-%m-%d %H:%M:%S')] ✓ $1" >> "$LOG_FILE"
}

error() {
    echo -e "${RED}✗ $1${NC}"
    echo "[$(date +'%Y-%m-%d %H:%M:%S')] ✗ $1" >> "$LOG_FILE"
}

warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
    echo "[$(date +'%Y-%m-%d %H:%M:%S')] ⚠ $1" >> "$LOG_FILE"
}

# Create log directory
create_log_dir() {
    mkdir -p "$PROJECT_ROOT/logs"
}

# Check Docker containers
check_containers() {
    log "Checking Docker containers..."

    cd "$PROJECT_ROOT"

    local unhealthy_containers=0

    # Check if containers are running
    while read -r line; do
        container_name=$(echo "$line" | awk '{print $1}')
        container_status=$(echo "$line" | awk '{print $4}')

        if [[ "$container_status" != "Up" ]]; then
            error "Container $container_name is not running (Status: $container_status)"
            unhealthy_containers=$((unhealthy_containers + 1))
        fi
    done < <(docker-compose -f docker-compose.prod.yml ps --format "table {{.Name}}\t{{.Service}}\t{{.Status}}")

    if [ $unhealthy_containers -eq 0 ]; then
        success "All containers are running"
    fi

    return $unhealthy_containers
}

# Check application health
check_application() {
    log "Checking application health..."

    local health_url="http://localhost/api/health"
    local response_code=$(curl -s -o /dev/null -w "%{http_code}" "$health_url")

    if [ "$response_code" -eq 200 ]; then
        success "Application health check passed"
        return 0
    else
        error "Application health check failed (HTTP $response_code)"
        return 1
    fi
}

# Check system resources
check_system_resources() {
    log "Checking system resources..."

    # CPU usage
    local cpu_usage=$(top -bn1 | grep "Cpu(s)" | sed "s/.*, *\([0-9.]*\)%* id.*/\1/" | awk '{print 100 - $1}')
    cpu_usage=$(printf "%.0f" "$cpu_usage")

    if (( $(echo "$cpu_usage > $CPU_THRESHOLD" | bc -l) )); then
        error "High CPU usage: ${cpu_usage}% (threshold: ${CPU_THRESHOLD}%)"
        return 1
    else
        success "CPU usage: ${cpu_usage}%"
    fi

    # Memory usage
    local memory_usage=$(free | grep Mem | awk '{printf "%.0f", $3/$2 * 100.0}')
    if (( memory_usage > MEMORY_THRESHOLD )); then
        error "High memory usage: ${memory_usage}% (threshold: ${MEMORY_THRESHOLD}%)"
        return 1
    else
        success "Memory usage: ${memory_usage}%"
    fi

    # Disk usage
    local disk_usage=$(df / | tail -1 | awk '{print $5}' | sed 's/%//')
    if (( disk_usage > DISK_THRESHOLD )); then
        error "High disk usage: ${disk_usage}% (threshold: ${DISK_THRESHOLD}%)"
        return 1
    else
        success "Disk usage: ${disk_usage}%"
    fi

    return 0
}

# Check database connections
check_database() {
    log "Checking database connections..."

    cd "$PROJECT_ROOT"

    # Check MySQL connections
    local mysql_connections=$(docker-compose -f docker-compose.prod.yml exec -T mysql mysql \
        -u erp_user -p"$MYSQL_PASSWORD" -e "SHOW PROCESSLIST;" 2>/dev/null | wc -l)

    if [ $? -eq 0 ]; then
        mysql_connections=$((mysql_connections - 1)) # Subtract header line
        success "Database connections: $mysql_connections"
    else
        error "Failed to check database connections"
        return 1
    fi

    return 0
}

# Check queue status
check_queues() {
    log "Checking queue status..."

    cd "$PROJECT_ROOT"

    # Check queue size
    local queue_size=$(docker-compose -f docker-compose.prod.yml exec -T app php artisan queue:status 2>/dev/null | grep -o '[0-9]\+' | head -1)

    if [ $? -eq 0 ]; then
        if [ "$queue_size" -gt 1000 ]; then
            warning "Large queue size: $queue_size jobs"
        else
            success "Queue size: $queue_size jobs"
        fi
    else
        error "Failed to check queue status"
        return 1
    fi

    return 0
}

# Send alert
send_alert() {
    local message="$1"
    local severity="${2:-warning}"

    if [ -n "$SLACK_WEBHOOK_URL" ]; then
        log "Sending $severity alert..."

        local color="warning"
        if [ "$severity" = "error" ]; then
            color="danger"
        elif [ "$severity" = "success" ]; then
            color="good"
        fi

        local payload="{
            \"channel\": \"$SLACK_CHANNEL\",
            \"attachments\": [{
                \"color\": \"$color\",
                \"title\": \"ERP Core Monitoring Alert\",
                \"text\": \"$message\",
                \"footer\": \"ERP Core Monitor\",
                \"ts\": $(date +%s)
            }]
        }"

        curl -X POST -H 'Content-type: application/json' \
            --data "$payload" \
            "$SLACK_WEBHOOK_URL" 2>/dev/null || warning "Failed to send alert"
    fi
}

# Main monitoring function
main() {
    create_log_dir

    echo "========================================"
    echo "    ERP Core System Monitor"
    echo "========================================"

    local alerts=0
    local alert_messages=""

    # Run checks
    if ! check_containers; then
        alerts=$((alerts + 1))
        alert_messages="${alert_messages}• Container issues detected\n"
    fi

    if ! check_application; then
        alerts=$((alerts + 1))
        alert_messages="${alert_messages}• Application health check failed\n"
    fi

    if ! check_system_resources; then
        alerts=$((alerts + 1))
        alert_messages="${alert_messages}• System resource issues detected\n"
    fi

    if ! check_database; then
        alerts=$((alerts + 1))
        alert_messages="${alert_messages}• Database connection issues\n"
    fi

    if ! check_queues; then
        alerts=$((alerts + 1))
        alert_messages="${alert_messages}• Queue processing issues\n"
    fi

    # Send alerts if any issues found
    if [ $alerts -gt 0 ]; then
        alert_messages="System monitoring detected $alerts issue(s):\n\n$alert_messages"
        send_alert "$alert_messages" "error"
        echo ""
        error "Monitoring completed with $alerts issue(s)"
        exit 1
    else
        success "All monitoring checks passed"
        # Send success alert only if explicitly requested
        if [ "${1:-}" = "--alert-success" ]; then
            send_alert "All systems operational ✓" "success"
        fi
    fi

    echo "========================================"
}

# Handle command line arguments
case "${1:-}" in
    "continuous")
        log "Starting continuous monitoring (press Ctrl+C to stop)..."
        while true; do
            main > /dev/null 2>&1
            sleep 300  # Check every 5 minutes
        done
        ;;
    "alert-success")
        main "--alert-success"
        ;;
    *)
        main
        ;;
esac