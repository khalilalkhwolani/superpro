# ERP Core API Documentation

## Overview

The ERP Core API is a comprehensive enterprise resource planning system built with Laravel and following Domain-Driven Design principles. The API provides endpoints for managing sales, inventory, accounting, purchasing, and human resources.

## Authentication

All API endpoints require authentication using Bearer tokens. Include the token in the Authorization header:

```
Authorization: Bearer {your_token_here}
```

### Login

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "roles": ["admin"],
      "permissions": ["manage-users", "view-reports"]
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
    "token_type": "Bearer",
    "expires_in": 3600
  }
}
```

## Rate Limiting

The API implements rate limiting to prevent abuse:
- **Authenticated users**: 200 requests per minute (500 for admins)
- **IP-based**: 100 requests per minute
- Rate limit headers are included in responses

## Error Handling

The API uses consistent error response formats:

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

Common HTTP status codes:
- `200`: Success
- `201`: Created
- `400`: Bad Request
- `401`: Unauthorized
- `403`: Forbidden
- `404`: Not Found
- `422`: Validation Error
- `429`: Too Many Requests
- `500`: Internal Server Error

## Core Endpoints

### Sales Management

#### Create Sales Invoice

```http
POST /api/sales/invoices
Authorization: Bearer {token}
Content-Type: application/json

{
  "customer_id": 1,
  "invoice_number": "INV-001",
  "invoice_date": "2024-01-15",
  "due_date": "2024-02-15",
  "branch_id": 1,
  "warehouse_id": 1,
  "tax_rate": 15.00,
  "discount_rate": 0.00,
  "notes": "Urgent delivery required",
  "items": [
    {
      "product_id": 1,
      "quantity": 10,
      "unit_price": 100.00,
      "cost_price": 80.00
    },
    {
      "product_id": 2,
      "quantity": 5,
      "unit_price": 200.00,
      "cost_price": 150.00
    }
  ]
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "invoice_number": "INV-001",
    "customer_id": 1,
    "total_amount": 1500.00,
    "paid_amount": 0.00,
    "status": "draft",
    "created_at": "2024-01-15T10:00:00Z"
  }
}
```

#### List Sales Invoices

```http
GET /api/sales/invoices?page=1&per_page=15&status=paid&customer_id=1&date_from=2024-01-01&date_to=2024-12-31
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "invoice_number": "INV-001",
        "customer": {
          "id": 1,
          "name": "ABC Company",
          "email": "contact@abc.com"
        },
        "total_amount": 1500.00,
        "status": "paid",
        "invoice_date": "2024-01-15"
      }
    ],
    "per_page": 15,
    "total": 1
  }
}
```

#### Process Customer Payment

```http
POST /api/customer-payments
Authorization: Bearer {token}
Content-Type: application/json

{
  "customer_id": 1,
  "sales_invoice_id": 1,
  "payment_date": "2024-01-16",
  "amount": 1500.00,
  "payment_method": "bank_transfer",
  "reference_number": "TXN-123456",
  "notes": "Full payment for INV-001"
}
```

### Inventory Management

#### Check Stock Availability

```http
POST /api/inventory/check-stock
Authorization: Bearer {token}
Content-Type: application/json

{
  "warehouse_id": 1,
  "items": [
    {
      "product_id": 1,
      "quantity": 10
    },
    {
      "product_id": 2,
      "quantity": 5
    }
  ]
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "sufficient_stock": true,
    "insufficient_items": []
  }
}
```

#### Create Stock Adjustment

```http
POST /api/inventory/stock-adjustments
Authorization: Bearer {token}
Content-Type: application/json

{
  "product_id": 1,
  "warehouse_id": 1,
  "quantity": 50,
  "type": "adjustment",
  "reason": "Initial stock entry"
}
```

### Customer Management

#### Create Customer

```http
POST /api/sales/customers
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "ABC Corporation",
  "email": "contact@abc.com",
  "phone": "+966501234567",
  "address": "Riyadh, Saudi Arabia",
  "is_active": true
}
```

#### Get Customer Balance

```http
GET /api/customers/1/balance
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "customer_id": 1,
    "outstanding_balance": 2500.00,
    "last_payment_date": "2024-01-16",
    "total_invoiced": 10000.00,
    "total_paid": 7500.00
  }
}
```

### Reporting

#### Financial Report

```http
GET /api/reports/financial?start_date=2024-01-01&end_date=2024-12-31&type=income_statement
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "report_type": "income_statement",
    "period": {
      "start_date": "2024-01-01",
      "end_date": "2024-12-31"
    },
    "summary": {
      "total_revenue": 50000.00,
      "total_expenses": 35000.00,
      "net_profit": 15000.00
    },
    "details": {
      "revenue": [
        {
          "account": "Sales Revenue",
          "amount": 50000.00
        }
      ],
      "expenses": [
        {
          "account": "Cost of Goods Sold",
          "amount": 25000.00
        },
        {
          "account": "Operating Expenses",
          "amount": 10000.00
        }
      ]
    }
  }
}
```

### User Management

#### Create User

```http
POST /api/admin/users
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Jane Smith",
  "email": "jane@example.com",
  "password": "secure_password_123",
  "password_confirmation": "secure_password_123",
  "roles": ["sales_manager"],
  "branch_id": 1,
  "warehouse_id": 1
}
```

#### Assign Role

```http
POST /api/admin/users/1/assign-role
Authorization: Bearer {token}
Content-Type: application/json

{
  "role": "sales_manager"
}
```

## Webhooks and Events

The system supports event-driven architecture with the following key events:

- `SalesInvoiceCreated`
- `PaymentReceived`
- `StockAdjusted`
- `JournalEntryPosted`

### Webhook Configuration

```http
POST /api/webhooks
Authorization: Bearer {token}
Content-Type: application/json

{
  "url": "https://your-app.com/webhooks/erp-events",
  "events": ["sales.invoice.created", "payment.received"],
  "secret": "your_webhook_secret"
}
```

## File Uploads

### Product Image Upload

```http
POST /api/inventory/products/1/upload-image
Authorization: Bearer {token}
Content-Type: multipart/form-data

file: [image file]
```

**Supported formats:** JPG, PNG, GIF (max 5MB)

## Data Export

### Export Sales Data

```http
GET /api/exports/sales?format=excel&start_date=2024-01-01&end_date=2024-12-31
Authorization: Bearer {token}
```

**Supported formats:** Excel, CSV, PDF

## Pagination

All list endpoints support pagination:

```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [...],
    "first_page_url": "http://api.example.com/api/sales/invoices?page=1",
    "from": 1,
    "last_page": 5,
    "last_page_url": "http://api.example.com/api/sales/invoices?page=5",
    "next_page_url": "http://api.example.com/api/sales/invoices?page=2",
    "path": "http://api.example.com/api/sales/invoices",
    "per_page": 15,
    "prev_page_url": null,
    "to": 15,
    "total": 73
  }
}
```

## Filtering and Sorting

Most list endpoints support filtering and sorting:

```http
GET /api/sales/invoices?status=paid&customer_id=1&sort_by=invoice_date&sort_order=desc
```

## Caching

The API implements intelligent caching:
- Dashboard metrics: 5 minutes
- Product listings: 15 minutes
- Customer data: 30 minutes
- Cache tags are used for efficient invalidation

## Security Features

- **Rate Limiting**: Prevents API abuse
- **Input Sanitization**: XSS and injection protection
- **CORS Protection**: Configured for allowed origins
- **SQL Injection Prevention**: Parameterized queries
- **File Upload Validation**: Type and size restrictions
- **Audit Logging**: All changes are logged

## Performance Benchmarks

- **Response Time**: <500ms for 95% of requests
- **Concurrent Users**: Supports 100+ simultaneous users
- **Database Queries**: Optimized with proper indexing
- **Caching**: 70%+ hit rate for frequently accessed data

## SDKs and Libraries

### PHP SDK

```php
use ERP\Client;

$client = new Client('your-api-token');

$invoice = $client->sales()->invoices()->create([
    'customer_id' => 1,
    'items' => [
        ['product_id' => 1, 'quantity' => 10, 'unit_price' => 100]
    ]
]);
```

### JavaScript SDK

```javascript
import { ERPClient } from 'erp-api-client';

const client = new ERPClient('your-api-token');

const invoices = await client.sales.invoices.list({
    status: 'paid',
    page: 1
});
```

## Troubleshooting

### Common Issues

1. **Rate Limit Exceeded**
   - Wait for the retry-after period
   - Implement exponential backoff

2. **Authentication Failed**
   - Verify token is valid and not expired
   - Check token permissions

3. **Validation Errors**
   - Review error messages for specific field issues
   - Ensure all required fields are provided

4. **Slow Responses**
   - Check your internet connection
   - Consider implementing client-side caching

## Support

For API support, contact the development team or refer to the comprehensive testing documentation in `ERP_COMPREHENSIVE_TESTING_PLAN.md`.