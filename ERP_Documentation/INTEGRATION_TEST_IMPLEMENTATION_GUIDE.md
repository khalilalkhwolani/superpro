# Integration Test Implementation Guide

## Overview

This guide documents the comprehensive integration testing implementation for the ERP system, covering all bounded contexts and their cross-domain integrations. The implementation includes test scenarios, code structure, and execution guidelines.

## Test Structure

```
backend/tests/Integration/
├── IntegrationTestCase.php                    # Base test class with shared functionality
├── Scenarios/
│   ├── CompleteBusinessProcesses/
│   │   ├── SalesProcessIntegrationTest.php   # End-to-end sales process
│   │   └── PurchasingProcessIntegrationTest.php # End-to-end purchasing process
│   ├── CrossDomainEvents/
│   │   └── EventCascadeIntegrationTest.php   # Event-driven integration tests
│   ├── DataConsistency/
│   │   └── DataConsistencyIntegrationTest.php # Data integrity validation
│   ├── Performance/
│   │   └── PerformanceIntegrationTest.php    # Performance and load testing
│   └── [Additional scenarios...]
└── Traits/
    └── [Reusable test traits...]
```

## Key Components

### 1. IntegrationTestCase Base Class

**Location**: `backend/tests/Integration/IntegrationTestCase.php`

**Features**:
- Database setup and cleanup
- Queue processing simulation
- Cross-domain consistency validation
- Helper methods for test data creation
- Performance monitoring utilities

**Key Methods**:
- `assertCrossDomainConsistency()`: Validates data integrity across contexts
- `processQueue()`: Simulates async processing
- `createTestCustomer()`, `createTestSupplier()`, `createTestProduct()`: Test data factories

### 2. Test Scenarios Implemented

#### Complete Business Process Tests

**Sales Process Integration** (`SalesProcessIntegrationTest.php`)
- End-to-end sales invoice lifecycle
- Credit limit validation
- Inventory availability checks
- Payment processing and balance updates
- Concurrent transaction handling

**Purchasing Process Integration** (`PurchasingProcessIntegrationTest.php`)
- Complete procurement cycle
- Purchase order approval workflows
- Goods receipt processing
- Supplier payment handling
- Partial receipt scenarios

#### Cross-Domain Event Integration Tests

**Event Cascade Testing** (`EventCascadeIntegrationTest.php`)
- Event firing and propagation
- Listener execution order
- Event payload validation
- Failure isolation and retry mechanisms
- Cross-context event isolation

#### Data Consistency Validation Tests

**Data Integrity Checks** (`DataConsistencyIntegrationTest.php`)
- Double-entry accounting validation
- Inventory balance consistency
- Customer/supplier balance accuracy
- Transaction isolation and rollback
- Referential integrity across contexts

#### Performance Integration Tests

**Load and Performance Testing** (`PerformanceIntegrationTest.php`)
- Bulk operation processing
- Concurrent transaction handling
- Database query performance
- Queue processing throughput
- Memory usage monitoring
- Cross-context transaction performance

## Test Categories and Coverage

### 1. Business Process Integration (85% Coverage Target)
- ✅ Complete sales cycle with all domain interactions
- ✅ Complete purchasing cycle with all domain interactions
- ✅ Multi-step business workflows
- ✅ Error scenarios and edge cases

### 2. Event-Driven Architecture (90% Coverage Target)
- ✅ Domain event publishing and consumption
- ✅ Cross-context event communication
- ✅ Event cascade handling
- ✅ Async processing reliability
- ✅ Event failure recovery

### 3. Data Consistency (95% Coverage Target)
- ✅ Double-entry accounting principles
- ✅ Inventory balance integrity
- ✅ Customer/supplier balance accuracy
- ✅ Transaction atomicity
- ✅ Referential integrity

### 4. Performance Benchmarks (80% Coverage Target)
- ✅ Response time validation (<500ms API calls)
- ✅ Throughput testing (100+ concurrent users)
- ✅ Memory usage limits (<100MB per operation)
- ✅ Database query optimization (<2s complex queries)

## Execution Guidelines

### Running Integration Tests

```bash
# Run all integration tests
php artisan test --testsuite=Integration

# Run specific test class
php artisan test --filter=SalesProcessIntegrationTest

# Run with coverage
php artisan test --testsuite=Integration --coverage

# Run performance tests only
php artisan test --filter=PerformanceIntegrationTest
```

### Test Environment Setup

```bash
# Ensure database is clean
php artisan migrate:fresh --seed

# Start queue worker for async testing
php artisan queue:work --tries=3 --timeout=30

# Run tests in parallel for performance
php artisan test --parallel --testsuite=Integration
```

### CI/CD Integration

```yaml
# .github/workflows/integration-tests.yml
name: Integration Tests

on: [push, pull_request]

jobs:
  integration-tests:
    runs-on: ubuntu-latest
    services:
      mysql:
        image: mysql:8.0
      redis:
        image: redis:7-alpine

    steps:
    - uses: actions/checkout@v4
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.2'
    - name: Install dependencies
      run: composer install
    - name: Setup environment
      run: cp .env.ci .env
    - name: Run migrations
      run: php artisan migrate
    - name: Run integration tests
      run: php artisan test --testsuite=Integration --coverage
```

## Test Data Management

### Test Data Factories

The `IntegrationTestCase` provides helper methods for consistent test data creation:

```php
// Create test customer
$customer = $this->createTestCustomer([
    'credit_limit' => 10000,
    'balance' => 0
]);

// Create test product with stock
$product = $this->createTestProduct(['price' => 1000]);
$this->addProductStock($product->id, 100);

// Create test supplier
$supplier = $this->createTestSupplier([
    'payment_terms' => 'net_30'
]);
```

### Data Cleanup

All tests extend `IntegrationTestCase` which:
- Uses `RefreshDatabase` trait for clean state
- Provides automatic cleanup between tests
- Validates cross-domain consistency after each test

## Performance Benchmarks

### Target Metrics

| Metric | Target | Test Method |
|--------|--------|-------------|
| API Response Time | <500ms | `test_bulk_sales_invoice_creation_performance` |
| Bulk Processing | <30s for 100 items | `test_bulk_sales_invoice_creation_performance` |
| Queue Throughput | >1 job/second | `test_queue_processing_performance` |
| Memory Usage | <100MB per operation | `test_memory_usage_during_bulk_operations` |
| Database Query | <2s for complex reports | `test_database_query_performance_under_load` |

### Monitoring Performance

Tests include built-in performance monitoring:

```php
$startTime = microtime(true);
// ... test operations ...
$totalTime = microtime(true) - $startTime;

$this->assertLessThan(30.0, $totalTime, "Operation took too long: {$totalTime}s");
```

## Error Handling and Debugging

### Common Issues

1. **Queue Processing Delays**
   - Ensure queue worker is running
   - Check `processQueue()` method calls
   - Verify async operations complete

2. **Data Consistency Failures**
   - Check cross-domain relationships
   - Verify event listeners are registered
   - Validate business rules implementation

3. **Performance Issues**
   - Monitor database indexes
   - Check for N+1 query problems
   - Validate caching strategies

### Debugging Tools

```php
// Enable query logging
DB::enableQueryLog();

// Inspect generated queries
dd(DB::getQueryLog());

// Monitor memory usage
$memoryUsage = memory_get_usage(true);
echo "Memory: " . ($memoryUsage / 1024 / 1024) . "MB\n";

// Track event firing
Event::listen('*', function ($event) {
    echo "Event fired: " . get_class($event) . "\n";
});
```

## Maintenance and Evolution

### Adding New Test Scenarios

1. **Create Test Class**: Extend `IntegrationTestCase`
2. **Define Test Methods**: Use descriptive names with business context
3. **Setup Test Data**: Use factory methods for consistency
4. **Validate Results**: Check cross-domain impacts
5. **Performance Checks**: Include timing assertions

### Updating Existing Tests

- **Business Rule Changes**: Update test expectations
- **New Domain Events**: Add event validation
- **Performance Improvements**: Adjust benchmark targets
- **New Integrations**: Add cross-context validation

### Test Organization

```
IntegrationTestCase.php
├── Scenarios/
│   ├── CompleteBusinessProcesses/     # End-to-end workflows
│   ├── CrossDomainEvents/             # Event-driven integration
│   ├── DataConsistency/               # Data integrity validation
│   ├── Performance/                   # Load and performance testing
│   ├── Security/                      # Authorization and security
│   └── ErrorHandling/                 # Failure scenarios and recovery
```

## Success Metrics

### Coverage Targets
- **Integration Test Coverage**: ≥85% of integration scenarios
- **Cross-Domain Integration**: 100% of bounded context interactions
- **Event-Driven Communication**: 95% of domain events tested
- **Data Consistency**: 100% validation of business rules

### Quality Gates
- All integration tests pass in CI/CD
- Performance benchmarks met
- No data consistency violations
- Cross-domain event communication reliable
- Error scenarios properly handled

## Conclusion

This comprehensive integration testing suite ensures the ERP system's reliability, performance, and data integrity across all bounded contexts. The test suite validates:

- ✅ Complete business process workflows
- ✅ Cross-domain data consistency
- ✅ Event-driven architecture reliability
- ✅ Performance under load
- ✅ Error handling and recovery
- ✅ Security and authorization

The implementation provides a solid foundation for maintaining system quality as the ERP evolves and new features are added.