#!/bin/bash

# ERP Core Production Deployment Script
# This script handles the complete deployment process for the ERP Core application

set -e  # Exit on any error

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
BACKEND_DIR="$PROJECT_ROOT/backend"
FRONTEND_DIR="$PROJECT_ROOT/Frontend"
ENV_FILE="$PROJECT_ROOT/.env.prod"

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

# Check if required tools are installed
check_dependencies() {
    log "Checking dependencies..."

    if ! command -v docker &> /dev/null; then
        error "Docker is not installed. Please install Docker first."
        exit 1
    fi

    if ! command -v docker-compose &> /dev/null; then
        error "Docker Compose is not installed. Please install Docker Compose first."
        exit 1
    fi

    success "Dependencies check passed"
}

# Validate environment file
validate_env() {
    log "Validating environment configuration..."

    if [ ! -f "$ENV_FILE" ]; then
        error "Environment file $ENV_FILE not found"
        exit 1
    fi

    # Check for required environment variables
    required_vars=("APP_KEY" "MYSQL_ROOT_PASSWORD" "MYSQL_PASSWORD" "DOMAIN")
    for var in "${required_vars[@]}"; do
        if ! grep -q "^$var=" "$ENV_FILE" || grep -q "^$var=CHANGE_THIS" "$ENV_FILE"; then
            error "Required environment variable $var is not set or has default value in $ENV_FILE"
            exit 1
        fi
    done

    success "Environment validation passed"
}

# Build frontend
build_frontend() {
    log "Building frontend application..."

    cd "$FRONTEND_DIR"

    # Install dependencies
    if [ -f "package-lock.json" ]; then
        npm ci
    else
        npm install
    fi

    # Build for production
    npm run build

    # Create dist directory if it doesn't exist
    mkdir -p "$PROJECT_ROOT/Frontend/dist"

    success "Frontend build completed"
}

# Deploy application
deploy_application() {
    log "Starting application deployment..."

    cd "$PROJECT_ROOT"

    # Stop existing containers
    log "Stopping existing containers..."
    docker-compose -f docker-compose.prod.yml down || true

    # Build and start containers
    log "Building and starting containers..."
    docker-compose -f docker-compose.prod.yml up -d --build

    # Wait for services to be ready
    log "Waiting for services to be ready..."
    sleep 30

    success "Application deployment completed"
}

# Run database migrations
run_migrations() {
    log "Running database migrations..."

    cd "$PROJECT_ROOT"

    # Run migrations
    docker-compose -f docker-compose.prod.yml exec -T app php artisan migrate --force

    # Seed database if needed
    read -p "Do you want to seed the database with initial data? (y/N): " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        docker-compose -f docker-compose.prod.yml exec -T app php artisan db:seed --force
    fi

    success "Database migrations completed"
}

# Setup SSL certificates (if enabled)
setup_ssl() {
    if [ "$SSL_ENABLED" = "true" ]; then
        log "Setting up SSL certificates..."

        # Check if certificates exist
        if [ ! -f "ssl/erp-core.crt" ] || [ ! -f "ssl/erp-core.key" ]; then
            warning "SSL certificates not found. Please place them in ssl/ directory"
            warning "Certificates should be named: erp-core.crt and erp-core.key"
        else
            success "SSL certificates found"
        fi
    else
        warning "SSL is disabled. Enable it in .env.prod when certificates are ready"
    fi
}

# Health check
health_check() {
    log "Performing health checks..."

    # Check if containers are running
    if ! docker-compose -f docker-compose.prod.yml ps | grep -q "Up"; then
        error "Some containers are not running"
        docker-compose -f docker-compose.prod.yml ps
        exit 1
    fi

    # Check application health
    max_attempts=30
    attempt=1

    while [ $attempt -le $max_attempts ]; do
        if curl -f -s "http://localhost/api/health" > /dev/null 2>&1; then
            success "Application health check passed"
            return 0
        fi

        log "Waiting for application to be ready... (attempt $attempt/$max_attempts)"
        sleep 10
        ((attempt++))
    done

    error "Application health check failed"
    exit 1
}

# Post-deployment tasks
post_deployment() {
    log "Running post-deployment tasks..."

    cd "$PROJECT_ROOT"

    # Clear and cache configuration
    docker-compose -f docker-compose.prod.yml exec -T app php artisan config:cache
    docker-compose -f docker-compose.prod.yml exec -T app php artisan route:cache
    docker-compose -f docker-compose.prod.yml exec -T app php artisan view:cache

    # Set proper permissions
    docker-compose -f docker-compose.prod.yml exec -T app chown -R www-data:www-data /var/www/html/storage
    docker-compose -f docker-compose.prod.yml exec -T app chmod -R 755 /var/www/html/storage

    success "Post-deployment tasks completed"
}

# Main deployment function
main() {
    echo "========================================"
    echo "  ERP Core Production Deployment"
    echo "========================================"

    check_dependencies
    validate_env
    build_frontend
    deploy_application
    run_migrations
    setup_ssl
    health_check
    post_deployment

    echo ""
    echo "========================================"
    success "Deployment completed successfully!"
    echo ""
    echo "Application is now running at: https://$DOMAIN"
    echo "API endpoints available at: https://api.$DOMAIN"
    echo ""
    warning "Don't forget to:"
    echo "  1. Update DNS records to point to this server"
    echo "  2. Configure monitoring and alerting"
    echo "  3. Set up automated backups"
    echo "  4. Review security settings"
    echo "========================================"
}

# Handle command line arguments
case "${1:-}" in
    "stop")
        log "Stopping application..."
        cd "$PROJECT_ROOT"
        docker-compose -f docker-compose.prod.yml down
        success "Application stopped"
        ;;
    "restart")
        log "Restarting application..."
        cd "$PROJECT_ROOT"
        docker-compose -f docker-compose.prod.yml restart
        success "Application restarted"
        ;;
    "logs")
        log "Showing application logs..."
        cd "$PROJECT_ROOT"
        docker-compose -f docker-compose.prod.yml logs -f
        ;;
    "status")
        log "Checking application status..."
        cd "$PROJECT_ROOT"
        docker-compose -f docker-compose.prod.yml ps
        ;;
    *)
        main
        ;;
esac