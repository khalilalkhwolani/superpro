# Artillery Load Testing Guide for ERP System

This guide provides comprehensive instructions for using Artillery to perform load testing on the ERP system, achieving 1000+ requests/second as required.

## Prerequisites

### 1. Install Artillery
```bash
npm install -g artillery
```

### 2. Install Additional Plugins (Optional but Recommended)
```bash
npm install -g artillery-plugin-metrics-by-endpoint
npm install -g artillery-plugin-expect
npm install -g artillery-plugin-publish-metrics
```

### 3. Start the ERP Application
```bash
cd backend
php artisan serve --host=0.0.0.0 --port=8000
```

### 4. Prepare Test Data
```bash
# Run migrations and seeders for testing
php artisan migrate --env=testing
php artisan db:seed --class=TestingSeeder --env=testing

# Create additional performance test data
php artisan tinker
```
```php
// In tinker, create large datasets
\App\Models\Customer::factory()->count(5000)->create();
\App\Domains\Inventory\Models\Product::factory()->count(2000)->create();
\App\Models\SalesInvoice::factory()->count(25000)->create();
exit
```

## Configuration Files

### Main Load Testing Configuration
- `artillery-config.yml` - Comprehensive load testing with multiple phases
- `artillery-stress-test.yml` - Extreme stress testing scenarios

## Running Load Tests

### 1. Basic Load Test (1000+ RPS Target)
```bash
artillery run artillery-config.yml
```

### 2. Stress Testing
```bash
artillery run artillery-stress-test.yml
```

### 3. Custom Load Profiles
```bash
# Quick smoke test
artillery run --overrides '{"config": {"phases": [{"duration": 60, "arrivalRate": 10}]}}' artillery-config.yml

# High load test
artillery run --overrides '{"config": {"phases": [{"duration": 300, "arrivalRate": 1000}]}}' artillery-config.yml
```

### 4. Environment-Specific Testing
```bash
# Development environment
artillery run --environment development artillery-config.yml

# Staging environment
artillery run --environment staging artillery-config.yml

# Production environment (use with caution!)
artillery run --environment production artillery-config.yml
```

## Test Scenarios

### Load Testing Scenarios
1. **ERP Load Testing** (70% weight)
   - Dashboard metrics retrieval
   - Sales invoices listing
   - Inventory items browsing
   - Customer data access

2. **ERP Stress Testing** (20% weight)
   - Invoice creation with complex data
   - Inventory adjustments
   - Bulk operations

3. **ERP Endurance Testing** (10% weight)
   - Financial reports generation
   - Analytics queries
   - Sustained moderate load

### Stress Testing Scenarios
1. **Database Stress Test**
   - Complex invoice creation
   - Large dataset queries

2. **Memory Stress Test**
   - Bulk inventory operations
   - Large report generation

3. **Rate Limiting Stress Test**
   - High-frequency API calls
   - Rate limit threshold testing

## Performance Metrics

### Key Metrics to Monitor

#### Response Times
- **p95**: 95th percentile response time
- **p99**: 99th percentile response time
- **Median**: Median response time

#### Throughput
- **Request Rate**: Requests per second
- **Data Transfer**: Bytes per second

#### Error Rates
- **HTTP Errors**: 4xx/5xx status codes
- **Timeouts**: ETIMEDOUT errors
- **Connection Errors**: ECONNREFUSED errors

#### System Resources
- **CPU Usage**: Server CPU utilization
- **Memory Usage**: RAM consumption
- **Database Connections**: Active DB connections

### Performance Targets

| Metric | Target | Critical Threshold |
|--------|--------|-------------------|
| p95 Response Time | < 1000ms | < 5000ms |
| p99 Response Time | < 2000ms | < 10000ms |
| Request Rate | > 800 RPS | > 500 RPS |
| Error Rate | < 1% | < 5% |
| Timeout Rate | < 1% | < 5% |

## Monitoring and Reporting

### Real-time Monitoring
```bash
# Run with verbose output
artillery run --output reports/load-test.json artillery-config.yml

# Monitor with custom reporters
artillery run --output reports/stress-test.html artillery-stress-test.yml
```

### System Resource Monitoring
```bash
# Monitor server resources during test
watch -n 1 'ps aux | grep php && free -h && df -h'

# Database monitoring
watch -n 1 'mysql -e "SHOW PROCESSLIST;"'

# Network monitoring
sudo iftop -i eth0
```

### Custom Metrics Collection
```bash
# Export metrics to external systems
artillery run --overrides '{
  "config": {
    "plugins": {
      "artillery-plugin-publish-metrics": {
        "target": "influxdb://localhost:8086/artillery_metrics"
      }
    }
  }
}' artillery-config.yml
```

## Analyzing Results

### Artillery Report Analysis
```bash
# View detailed report
artillery report reports/load-test.json

# Compare multiple test runs
artillery report reports/test1.json reports/test2.json
```

### Key Insights to Look For

1. **Bottlenecks Identification**
   - Which endpoints have highest response times?
   - Which scenarios cause most errors?
   - When does performance degrade?

2. **Scaling Analysis**
   - How does performance change with load?
   - At what point does the system break?
   - What's the maximum sustainable load?

3. **Resource Utilization**
   - CPU, memory, and disk I/O patterns
   - Database connection pool usage
   - Cache hit/miss ratios

## Troubleshooting

### Common Issues

#### Low Request Rates
```bash
# Check Artillery configuration
artillery run --dry-run artillery-config.yml

# Monitor system resources
top
iotop
```

#### High Error Rates
```bash
# Check application logs
tail -f storage/logs/laravel.log

# Monitor database connections
mysql -e "SHOW PROCESSLIST;"

# Check PHP-FPM status
sudo systemctl status php8.1-fpm
```

#### Memory Issues
```bash
# Monitor PHP memory usage
ps aux --sort=-%mem | head

# Check PHP memory limits
php -r "echo ini_get('memory_limit');"
```

### Performance Tuning

#### Database Optimization
```sql
-- Add performance indexes
CREATE INDEX idx_invoices_status_date ON sales_invoices (status, created_at);
CREATE INDEX idx_inventory_product_warehouse ON inventory (product_id, warehouse_id);

-- Optimize queries
EXPLAIN SELECT * FROM sales_invoices WHERE status = 'confirmed';
```

#### Application Optimization
```php
// Enable OPcache
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=7963

// Enable query result caching
Cache::remember('expensive_query', 300, function () {
    return DB::select('SELECT * FROM large_table');
});
```

#### Server Optimization
```bash
# Tune PHP-FPM
pm = static
pm.max_children = 100

# Configure web server
worker_processes 4;
worker_connections 1024;
```

## Advanced Testing Scenarios

### Distributed Load Testing
```bash
# Run Artillery in cluster mode
artillery run-cluster artillery-config.yml --count 5 --workers 10
```

### Custom Test Scripts
```javascript
// custom-functions.js
module.exports = {
  generateBulkAdjustments: function(context, events, done) {
    const adjustments = [];
    for (let i = 0; i < context.vars.count; i++) {
      adjustments.push({
        product_id: Math.floor(Math.random() * 500) + 1,
        warehouse_id: 1,
        quantity: Math.floor(Math.random() * 10) - 5,
        type: 'adjustment',
        reason: 'Load test adjustment'
      });
    }
    context.vars.adjustments = adjustments;
    return done();
  }
};
```

### Integration with CI/CD
```yaml
# .github/workflows/load-testing.yml
name: Load Testing
on: [push, pull_request]
jobs:
  load-test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.1'
      - name: Run Load Tests
        run: |
          npm install -g artillery
          artillery run artillery-config.yml --output report.json
      - name: Upload Results
        uses: actions/upload-artifact@v2
        with:
          name: load-test-results
          path: report.json
```

## Best Practices

### Test Environment Setup
1. Use dedicated testing environment
2. Ensure sufficient hardware resources
3. Monitor all system components
4. Use realistic test data

### Test Execution
1. Start with small loads and gradually increase
2. Run tests multiple times for consistency
3. Monitor for memory leaks during long tests
4. Document all performance regressions

### Result Interpretation
1. Focus on trends, not individual measurements
2. Compare results across different configurations
3. Identify performance bottlenecks
4. Set realistic performance budgets

## Support and Resources

- [Artillery Documentation](https://artillery.io/docs/)
- [Laravel Performance Best Practices](https://laravel.com/docs/optimization)
- [PHP Performance Guide](https://php.net/manual/en/features.performance.php)

---

**Note**: Always test in a staging environment before running load tests in production. Monitor system resources closely and have rollback plans ready.