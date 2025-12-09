# ERP Bounded Contexts Architecture Diagram

```mermaid
graph TB
    %% Define Bounded Contexts
    subgraph "Sales Context"
        SI[SalesInvoice<br/>Aggregate Root]
        SO[SalesOrder<br/>Aggregate Root]
        C[Customer<br/>Aggregate Root]
        P[Promotion<br/>Aggregate Root]
        CO[Coupon<br/>Aggregate Root]
        MC[MarketingCampaign<br/>Aggregate Root]
    end

    subgraph "Purchasing Context"
        PO[PurchaseOrder<br/>Aggregate Root]
        PI[PurchaseInvoice<br/>Aggregate Root]
        S[Supplier<br/>Aggregate Root]
        GR[GoodsReceipt<br/>Aggregate Root]
    end

    subgraph "Inventory Context"
        PR[Product<br/>Aggregate Root]
        I[Inventory<br/>Aggregate Root]
        W[Warehouse<br/>Aggregate Root]
        SA[StockAdjustment<br/>Aggregate Root]
    end

    subgraph "Accounting Context"
        JE[JournalEntry<br/>Aggregate Root]
        CA[ChartOfAccount<br/>Aggregate Root]
        AP[AccountingPeriod<br/>Aggregate Root]
    end

    subgraph "Finance Context"
        B[Budget<br/>Aggregate Root]
        CF[CashFlow<br/>Aggregate Root]
        FR[FinancialReport<br/>Aggregate Root]
    end

    subgraph "Human Resources Context"
        E[Employee<br/>Aggregate Root]
        D[Department<br/>Aggregate Root]
        POS[Position<br/>Aggregate Root]
        PAY[Payroll<br/>Aggregate Root]
    end

    %% Shared Kernel
    subgraph "Shared Kernel"
        U[User]
        BRC[Branch]
        CUR[Currency]
    end

    %% Context Relationships
    SI -->|creates| JE
    PI -->|creates| JE
    SA -->|may create| JE
    PAY -->|affects| CF

    SO -.->|reserves| I
    I -.->|affects| SO

    C -.->|credit limit| FR
    FR -.->|affects| C

    %% Event Flow
    SI -.->|SalesInvoiceCreated| JE
    PI -.->|PurchaseInvoiceCreated| JE
    I -.->|StockLevelChanged| PO

    %% Anti-Corruption Layer
    ACL1[Anti-Corruption<br/>Layer] --> SI
    ACL1 --> JE
    ACL2[Anti-Corruption<br/>Layer] --> PI
    ACL2 --> JE

    %% Styling
    classDef context fill:#e1f5fe,stroke:#01579b,stroke-width:2px
    classDef shared fill:#f3e5f5,stroke:#4a148c,stroke-width:2px
    classDef acl fill:#fff3e0,stroke:#e65100,stroke-width:2px

    class SI,SO,C,P,CO,MC,PO,PI,S,GR,PR,I,W,SA,JE,CA,AP,B,CF,FR,E,D,POS,PAY context
    class U,BRC,CUR shared
    class ACL1,ACL2 acl
```

## Context Relationship Patterns

### Partnership Pattern
- **Sales ↔ Inventory**: Close collaboration for order fulfillment
- **Purchasing ↔ Inventory**: Procurement affects stock levels

### Customer-Supplier Pattern
- **Sales → Accounting**: Sales provides transaction data
- **Purchasing → Accounting**: Purchasing provides transaction data
- **HR → Finance**: Payroll affects financial planning

### Conformist Pattern
- **All Contexts → Accounting**: Follow standard accounting principles
- **All Contexts → Shared Kernel**: Use common concepts

### Separate Ways Pattern
- **Marketing Campaigns**: Independent of accounting concerns
- **Employee Training**: Independent of sales operations

## Integration Styles

### Event-Driven (Asynchronous)
```mermaid
sequenceDiagram
    participant Sales
    participant EventBus
    participant Accounting
    Sales->>EventBus: SalesInvoiceCreated
    EventBus->>Accounting: Handle SalesInvoiceCreated
    Accounting->>Accounting: Create Journal Entry
```

### API Integration (Synchronous)
```mermaid
sequenceDiagram
    participant Sales
    participant ACL
    participant Accounting
    Sales->>ACL: Get Account Balance
    ACL->>Accounting: Query Balance
    Accounting-->>ACL: Return Balance
    ACL-->>Sales: Transformed Response
```

### Shared Database (Read Models)
```mermaid
graph LR
    A[Sales DB<br/>Write Model] --> M[Shared Read DB]
    B[Accounting DB<br/>Write Model] --> M
    M --> R[Reporting Service]
```

## Evolutionary Path

### Current State (Monolith with Domains)
```
Single Application
├── Sales Domain
├── Accounting Domain
├── Inventory Domain
└── Shared Infrastructure
```

### Target State (Bounded Contexts)
```
Sales Context          Accounting Context
├── Sales Bounded      ├── Accounting Bounded
│   Context            │   Context
│                      │
Inventory Context      Finance Context
├── Inventory Bounded  ├── Finance Bounded
    Context                Context
```

### Migration Strategy
1. **Phase 1**: Define boundaries and contracts
2. **Phase 2**: Implement anti-corruption layers
3. **Phase 3**: Extract contexts to modules
4. **Phase 4**: Independent deployment pipelines