#!/bin/bash

# ERP Core SSL Certificate Setup Script
# This script helps set up SSL certificates for production

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# Configuration
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(cd "$SCRIPT_DIR/.." && pwd)"
SSL_DIR="$PROJECT_ROOT/ssl"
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

# Load environment variables
load_env() {
    if [ -f "$ENV_FILE" ]; then
        source "$ENV_FILE"
    fi
}

# Create SSL directory
create_ssl_dir() {
    mkdir -p "$SSL_DIR"
    chmod 700 "$SSL_DIR"
    success "SSL directory created: $SSL_DIR"
}

# Generate self-signed certificate (for development/testing)
generate_self_signed() {
    log "Generating self-signed SSL certificate..."

    local domain=${DOMAIN:-"erp.yourdomain.com"}
    local cert_file="$SSL_DIR/erp-core.crt"
    local key_file="$SSL_DIR/erp-core.key"

    # Generate private key
    openssl genrsa -out "$key_file" 2048

    # Generate certificate signing request
    openssl req -new -key "$key_file" -out "$SSL_DIR/erp-core.csr" \
        -subj "/C=US/ST=State/L=City/O=Organization/CN=$domain"

    # Generate self-signed certificate
    openssl x509 -req -days 365 -in "$SSL_DIR/erp-core.csr" \
        -signkey "$key_file" -out "$cert_file"

    # Set proper permissions
    chmod 600 "$key_file"
    chmod 644 "$cert_file"

    success "Self-signed certificate generated"
    warning "This is for testing only. Use Let's Encrypt for production!"
}

# Setup Let's Encrypt with Certbot
setup_letsencrypt() {
    log "Setting up Let's Encrypt SSL certificate..."

    if ! command -v certbot &> /dev/null; then
        error "Certbot is not installed. Please install it first:"
        echo "  Ubuntu/Debian: sudo apt install certbot python3-certbot-nginx"
        echo "  CentOS/RHEL: sudo yum install certbot python-certbot-nginx"
        exit 1
    fi

    local domain=${DOMAIN:-"erp.yourdomain.com"}

    # Check if nginx is running
    if ! pgrep -x "nginx" > /dev/null; then
        warning "Nginx is not running. Starting it for certificate generation..."
        cd "$PROJECT_ROOT"
        docker-compose -f docker-compose.prod.yml up -d nginx
        sleep 5
    fi

    # Generate certificate
    sudo certbot certonly --nginx -d "$domain" -d "www.$domain" -d "api.$domain"

    # Copy certificates to project directory
    sudo cp "/etc/letsencrypt/live/$domain/fullchain.pem" "$SSL_DIR/erp-core.crt"
    sudo cp "/etc/letsencrypt/live/$domain/privkey.pem" "$SSL_DIR/erp-core.key"

    # Set proper permissions
    sudo chmod 644 "$SSL_DIR/erp-core.crt"
    sudo chmod 600 "$SSL_DIR/erp-core.key"

    # Setup auto-renewal
    setup_auto_renewal

    success "Let's Encrypt certificate installed"
}

# Setup automatic renewal
setup_auto_renewal() {
    log "Setting up automatic certificate renewal..."

    local renewal_script="$SCRIPT_DIR/renew-ssl.sh"

    cat > "$renewal_script" << 'EOF'
#!/bin/bash
# SSL Certificate Renewal Script

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SSL_DIR="$PROJECT_ROOT/ssl"
ENV_FILE="$PROJECT_ROOT/.env.prod"

# Load environment
if [ -f "$ENV_FILE" ]; then
    source "$ENV_FILE"
fi

DOMAIN=${DOMAIN:-"erp.yourdomain.com"}

# Renew certificate
certbot renew

# Copy renewed certificates
if [ -f "/etc/letsencrypt/live/$DOMAIN/fullchain.pem" ]; then
    cp "/etc/letsencrypt/live/$DOMAIN/fullchain.pem" "$SSL_DIR/erp-core.crt"
    cp "/etc/letsencrypt/live/$DOMAIN/privkey.pem" "$SSL_DIR/erp-core.key"
    
    # Reload nginx
    cd "$PROJECT_ROOT"
    docker-compose -f docker-compose.prod.yml exec nginx nginx -s reload
    
    echo "SSL certificates renewed and nginx reloaded"
fi
EOF

    chmod +x "$renewal_script"

    # Add to crontab (weekly renewal check)
    local cron_job="0 12 * * 1 $renewal_script"
    if ! crontab -l | grep -q "$renewal_script"; then
        (crontab -l ; echo "$cron_job") | crontab -
        success "Auto-renewal cron job added"
    fi
}

# Validate certificate
validate_certificate() {
    log "Validating SSL certificate..."

    local cert_file="$SSL_DIR/erp-core.crt"
    local key_file="$SSL_DIR/erp-core.key"

    if [ ! -f "$cert_file" ] || [ ! -f "$key_file" ]; then
        error "Certificate files not found"
        return 1
    fi

    # Check certificate validity
    if openssl x509 -checkend 86400 -noout -in "$cert_file" > /dev/null 2>&1; then
        success "Certificate is valid (expires in more than 24 hours)"
    else
        warning "Certificate expires within 24 hours"
    fi

    # Check certificate details
    local subject=$(openssl x509 -subject -noout -in "$cert_file" | sed 's/subject=//')
    local issuer=$(openssl x509 -issuer -noout -in "$cert_file" | sed 's/issuer=//')
    local expiry=$(openssl x509 -enddate -noout -in "$cert_file" | sed 's/notAfter=//')

    echo "Subject: $subject"
    echo "Issuer: $issuer"
    echo "Expires: $expiry"

    success "Certificate validation completed"
}

# Setup SSL configuration in nginx
update_nginx_ssl() {
    log "Updating nginx SSL configuration..."

    local nginx_config="$PROJECT_ROOT/nginx/sites-enabled/erp-core.conf"

    if [ -f "$nginx_config" ]; then
        # Enable SSL in configuration
        sed -i 's/ssl_certificate \/etc\/ssl\/certs\/erp-core.crt/ssl_certificate \/etc\/ssl\/certs\/erp-core.crt/' "$nginx_config"
        sed -i 's/ssl_certificate_key \/etc\/ssl\/certs\/erp-core.key/ssl_certificate_key \/etc\/ssl\/certs\/erp-core.key/' "$nginx_config"

        success "Nginx SSL configuration updated"
    else
        warning "Nginx configuration not found"
    fi
}

# Main SSL setup function
main() {
    echo "========================================"
    echo "    ERP Core SSL Certificate Setup"
    echo "========================================"

    load_env
    create_ssl_dir

    case "${1:-}" in
        "self-signed")
            generate_self_signed
            update_nginx_ssl
            ;;
        "letsencrypt")
            setup_letsencrypt
            update_nginx_ssl
            ;;
        "validate")
            validate_certificate
            ;;
        "renew")
            setup_auto_renewal
            ;;
        *)
            echo "Usage: $0 [self-signed|letsencrypt|validate|renew]"
            echo ""
            echo "Commands:"
            echo "  self-signed  Generate self-signed certificate (for testing)"
            echo "  letsencrypt  Setup Let's Encrypt certificate (for production)"
            echo "  validate     Validate existing certificate"
            echo "  renew        Setup automatic renewal"
            echo ""
            warning "For production, use 'letsencrypt' option"
            exit 1
            ;;
    esac

    echo ""
    echo "========================================"
    success "SSL setup completed!"
    echo ""
    if [ -n "$DOMAIN" ]; then
        echo "SSL configured for: https://$DOMAIN"
    fi
    echo "========================================"
}

main "$@"