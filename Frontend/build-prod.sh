#!/bin/bash

# ERP Core Frontend Production Build Script
# This script builds the frontend for production deployment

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
BUILD_DIR="$SCRIPT_DIR/dist"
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

# Check Node.js version
check_node_version() {
    log "Checking Node.js version..."

    if ! command -v node &> /dev/null; then
        error "Node.js is not installed"
        exit 1
    fi

    local node_version=$(node --version | sed 's/v//')
    local required_version="18.0.0"

    if ! [ "$(printf '%s\n' "$required_version" "$node_version" | sort -V | head -n1)" = "$required_version" ]; then
        error "Node.js version $node_version is too old. Required: $required_version+"
        exit 1
    fi

    success "Node.js version: $node_version"
}

# Check npm
check_npm() {
    log "Checking npm..."

    if ! command -v npm &> /dev/null; then
        error "npm is not installed"
        exit 1
    fi

    local npm_version=$(npm --version)
    success "npm version: $npm_version"
}

# Install dependencies
install_dependencies() {
    log "Installing dependencies..."

    if [ -f "package-lock.json" ]; then
        npm ci --production=false
    else
        npm install
    fi

    success "Dependencies installed"
}

# Set production environment variables
set_env_vars() {
    log "Setting production environment variables..."

    # Load production environment if available
    if [ -f "$ENV_FILE" ]; then
        source "$ENV_FILE"
    fi

    # Set Vite environment variables
    export VITE_APP_ENV=production
    export VITE_APP_API_URL=${VITE_APP_API_URL:-"https://api.${DOMAIN:-erp.yourdomain.com}"}
    export VITE_APP_VERSION=$(node -p "require('./package.json').version")
    export VITE_APP_BUILD_DATE=$(date -u +"%Y-%m-%dT%H:%M:%SZ")

    success "Environment variables set"
}

# Pre-build checks
pre_build_checks() {
    log "Running pre-build checks..."

    # Check if required files exist
    local required_files=("package.json" "vite.config.ts" "index.html" "src/main.tsx")

    for file in "${required_files[@]}"; do
        if [ ! -f "$file" ]; then
            error "Required file missing: $file"
            exit 1
        fi
    done

    # Check TypeScript compilation
    if command -v tsc &> /dev/null; then
        log "Running TypeScript type check..."
        npx tsc --noEmit
        success "TypeScript check passed"
    else
        warning "TypeScript not available, skipping type check"
    fi

    success "Pre-build checks completed"
}

# Build application
build_app() {
    log "Building application for production..."

    # Clean previous build
    if [ -d "$BUILD_DIR" ]; then
        rm -rf "$BUILD_DIR"
    fi

    # Build with Vite
    npm run build

    # Check if build was successful
    if [ ! -d "$BUILD_DIR" ]; then
        error "Build failed - dist directory not created"
        exit 1
    fi

    success "Application built successfully"
}

# Optimize build
optimize_build() {
    log "Optimizing build..."

    # Check bundle size
    local js_files=$(find "$BUILD_DIR" -name "*.js" -type f)
    local css_files=$(find "$BUILD_DIR" -name "*.css" -type f)

    local total_js_size=0
    local total_css_size=0

    for file in $js_files; do
        local size=$(stat -f%z "$file" 2>/dev/null || stat -c%s "$file" 2>/dev/null || echo "0")
        total_js_size=$((total_js_size + size))
    done

    for file in $css_files; do
        local size=$(stat -f%z "$file" 2>/dev/null || stat -c%s "$file" 2>/dev/null || echo "0")
        total_css_size=$((total_css_size + size))
    done

    local js_size_mb=$(echo "scale=2; $total_js_size / 1048576" | bc 2>/dev/null || echo "0")
    local css_size_mb=$(echo "scale=2; $total_css_size / 1048576" | bc 2>/dev/null || echo "0")

    success "JavaScript bundle size: ${js_size_mb}MB"
    success "CSS bundle size: ${css_size_mb}MB"

    # Warn if bundle is too large
    if (( $(echo "$js_size_mb > 5.0" | bc -l 2>/dev/null || echo "0") )); then
        warning "JavaScript bundle is quite large (>5MB). Consider code splitting or optimization."
    fi
}

# Generate build info
generate_build_info() {
    log "Generating build information..."

    local build_info="$BUILD_DIR/build-info.json"

    cat > "$build_info" << EOF
{
  "version": "$(node -p "require('./package.json').version")",
  "buildDate": "$(date -u +"%Y-%m-%dT%H:%M:%SZ")",
  "commit": "$(git rev-parse HEAD 2>/dev/null || echo 'unknown')",
  "branch": "$(git branch --show-current 2>/dev/null || echo 'unknown')",
  "nodeVersion": "$(node --version)",
  "npmVersion": "$(npm --version)",
  "environment": "production"
}
EOF

    success "Build information generated"
}

# Post-build validation
validate_build() {
    log "Validating build..."

    # Check for required files in dist
    local required_dist_files=("index.html" "assets")

    for file in "${required_dist_files[@]}"; do
        if [ ! -e "$BUILD_DIR/$file" ]; then
            error "Required build file missing: $file"
            exit 1
        fi
    done

    # Check if index.html references assets correctly
    if ! grep -q "assets/" "$BUILD_DIR/index.html"; then
        warning "index.html may not reference assets correctly"
    fi

    success "Build validation passed"
}

# Create deployment package (optional)
create_deployment_package() {
    if [ "${CREATE_PACKAGE:-false}" = "true" ]; then
        log "Creating deployment package..."

        local package_name="erp-frontend-$(date +%Y%m%d_%H%M%S).tar.gz"
        local temp_dir=$(mktemp -d)

        cp -r "$BUILD_DIR" "$temp_dir/frontend"

        cd "$temp_dir"
        tar -czf "$PROJECT_ROOT/$package_name" frontend/

        cd "$PROJECT_ROOT"
        rm -rf "$temp_dir"

        success "Deployment package created: $package_name"
    fi
}

# Main build function
main() {
    echo "========================================"
    echo "  ERP Core Frontend Production Build"
    echo "========================================"

    check_node_version
    check_npm
    install_dependencies
    set_env_vars
    pre_build_checks
    build_app
    optimize_build
    generate_build_info
    validate_build
    create_deployment_package

    echo ""
    echo "========================================"
    success "Frontend build completed successfully!"
    echo ""
    echo "Build output location: $BUILD_DIR"
    echo "Build size: $(du -sh "$BUILD_DIR" | cut -f1)"
    echo ""
    if [ -n "$DOMAIN" ]; then
        echo "Ready for deployment to: https://$DOMAIN"
    fi
    echo "========================================"
}

# Handle command line arguments
case "${1:-}" in
    "clean")
        log "Cleaning build directory..."
        rm -rf "$BUILD_DIR"
        success "Build directory cleaned"
        ;;
    "package")
        CREATE_PACKAGE=true main
        ;;
    *)
        main
        ;;
esac