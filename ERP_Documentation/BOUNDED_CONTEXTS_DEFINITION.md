# ERP System Bounded Contexts Definition

## Overview

This document defines the Bounded Contexts for the ERP system following Domain-Driven Design (DDD) principles. Each bounded context represents a distinct business domain with its own ubiquitous language, business rules, and models.

## Bounded Contexts

### 1. Sales Context
**Purpose**: Manages all sales-related operations including customer management, order processing, and revenue generation.

**Core Concepts**:
- SalesInvoice (Aggregate Root)
- SalesOrder (Aggregate Root)
- Customer (Aggregate Root)
- Promotion (Aggregate Root)
- Coupon (Aggregate Root)
- MarketingCampaign (Aggregate Root)

**Business Rules**:
- Invoices must have at least one item
- Customers have credit limits
- Promotions have validity periods
- Coupons can be used once per customer

**Value Objects**:
- Money (SAR, USD, etc.)
- Quantity (with units)
- Address
- ContactInfo

### 2. Purchasing Context
**Purpose**: Handles procurement operations, supplier management, and purchase order processing.

**Core Concepts**:
- PurchaseOrder (Aggregate Root)
- PurchaseInvoice (Aggregate Root)
- Supplier (Aggregate Root)
- GoodsReceipt (Aggregate Root)

**Business Rules**:
- Purchase orders require approval above certain amounts
- Suppliers have payment terms
- Goods receipts must match purchase orders
- Quality inspections may be required

**Value Objects**:
- Money
- Quantity
- Address
- ContactInfo

### 3. Inventory Context
**Purpose**: Manages stock levels, warehouse operations, and inventory movements.

**Core Concepts**:
- Product (Aggregate Root)
- Inventory (Aggregate Root)
- Warehouse (Aggregate Root)
- StockAdjustment (Aggregate Root)
- InventoryMovement (Entity)

**Business Rules**:
- Stock levels cannot go negative
- Reorder points trigger purchase orders
- Warehouse transfers require authorization
- Inventory counts must be reconciled

**Value Objects**:
- Quantity
- SKU
- Barcode
- Location

### 4. Accounting Context
**Purpose**: Manages financial transactions, ledger entries, and financial reporting.

**Core Concepts**:
- JournalEntry (Aggregate Root)
- ChartOfAccount (Aggregate Root)
- AccountingPeriod (Aggregate Root)
- AccountBalance (Entity)

**Business Rules**:
- Journal entries must balance (debits = credits)
- Accounting periods have specific closing procedures
- Chart of accounts follows standard classifications
- Audit trails are maintained for all changes

**Value Objects**:
- Money
- AccountCode
- EntryNumber

### 5. Finance Context
**Purpose**: Handles financial planning, budgeting, cash flow management, and advanced reporting.

**Core Concepts**:
- Budget (Aggregate Root)
- CashFlow (Aggregate Root)
- FinancialReport (Aggregate Root)
- Forecast (Aggregate Root)

**Business Rules**:
- Budgets have approval workflows
- Cash flow projections consider payment terms
- Financial reports follow regulatory standards
- Forecasts use historical data and trends

**Value Objects**:
- Money
- Percentage
- DateRange

### 6. Human Resources Context
**Purpose**: Manages employee lifecycle, payroll, attendance, and organizational structure.

**Core Concepts**:
- Employee (Aggregate Root)
- Department (Aggregate Root)
- Position (Aggregate Root)
- Payroll (Aggregate Root)
- Attendance (Aggregate Root)

**Business Rules**:
- Employees have employment contracts
- Payroll calculations consider tax regulations
- Attendance tracking affects payroll
- Performance reviews impact promotions

**Value Objects**:
- Salary
- EmployeeId
- DepartmentCode

## Context Relationships

### Upstream/Downstream Relationships

```
Sales Context → Accounting Context (Sales transactions create journal entries)
Purchasing Context → Accounting Context (Purchase transactions create journal entries)
Inventory Context → Accounting Context (Stock adjustments may create journal entries)
Human Resources Context → Finance Context (Payroll affects cash flow)
```

### Shared Kernel

**Shared Concepts** (used across multiple contexts):
- User (from Authentication Context)
- Branch (organizational unit)
- Currency (financial)
- Date/Time handling

### Anti-Corruption Layer

**Sales Context → Accounting Context**:
- SalesInvoiceCreated event triggers journal entry creation
- Uses Accounting Service interface to avoid direct coupling

**Purchasing Context → Accounting Context**:
- PurchaseInvoiceCreated event triggers journal entry creation
- Uses Accounting Service interface

**Inventory Context → Accounting Context**:
- StockAdjustmentCreated event may trigger journal entry creation
- Uses Accounting Service interface

### Context Mapping Patterns

1. **Partnership**: Sales and Inventory contexts work closely together
   - Sales orders reserve inventory
   - Inventory levels affect sales availability

2. **Customer-Supplier**: Sales Context supplies customer data to Finance Context
   - Customer credit limits managed in Finance affect Sales

3. **Conformist**: All contexts conform to Accounting standards
   - Journal entries follow standard double-entry accounting

4. **Separate Ways**: Marketing campaigns in Sales don't affect Accounting directly
   - No integration needed between these concerns

## Domain Events for Cross-Context Communication

### Sales Context Events
- `SalesInvoiceCreated`
- `SalesInvoiceConfirmed`
- `SalesInvoicePaid`
- `SalesOrderCreated`
- `CustomerCreditLimitExceeded`

### Purchasing Context Events
- `PurchaseOrderCreated`
- `PurchaseOrderApproved`
- `PurchaseInvoiceCreated`
- `GoodsReceived`

### Inventory Context Events
- `StockLevelChanged`
- `StockAdjustmentCreated`
- `ProductCreated`
- `WarehouseTransferCompleted`

### Accounting Context Events
- `JournalEntryPosted`
- `AccountingPeriodClosed`
- `AccountBalanceUpdated`

### Human Resources Context Events
- `EmployeeHired`
- `EmployeeTerminated`
- `PayrollProcessed`

## Integration Patterns

### Event-Driven Integration
- Domain events published to message bus
- Event handlers in consuming contexts
- Asynchronous processing for performance

### API Integration
- RESTful APIs for synchronous communication
- Service interfaces for loose coupling
- Anti-corruption layers prevent model leakage

### Shared Database (Limited)
- Only for read models and reporting
- Contexts maintain their own write models
- CQRS pattern for complex queries

## Context Boundaries Enforcement

### Code Organization
```
src/
├── Sales/
│   ├── Domain/
│   ├── Application/
│   └── Infrastructure/
├── Accounting/
│   ├── Domain/
│   ├── Application/
│   └── Infrastructure/
└── Shared/
    ├── Kernel/
    └── Infrastructure/
```

### Database Schema
- Each context has its own database schema
- Foreign keys only within context boundaries
- Integration tables for cross-context relationships

### Team Organization
- Each bounded context owned by dedicated team
- Context owners responsible for business rules
- Integration contracts negotiated between teams

## Migration Strategy

### Phase 1: Context Identification
- Define clear boundaries
- Identify shared concepts
- Document integration points

### Phase 2: Anti-Corruption Layers
- Implement ACLs for existing integrations
- Create service interfaces
- Establish event publishing

### Phase 3: Context Separation
- Extract contexts to separate modules
- Implement proper domain models
- Establish automated testing

### Phase 4: Independent Deployment
- Separate CI/CD pipelines
- Independent scaling
- Microservice architecture readiness

## Success Metrics

- **Low Coupling**: Changes in one context don't affect others
- **High Cohesion**: Related functionality grouped together
- **Independent Deployments**: Contexts can be deployed separately
- **Team Autonomy**: Teams can work independently
- **Business Alignment**: Contexts match business capabilities