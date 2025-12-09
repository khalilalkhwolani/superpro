# ERP Core API Testing Suite - Postman Collection

## 📋 **Overview**
This comprehensive Postman collection provides end-to-end testing for the ERP Core system, covering the complete sales, inventory, and accounting workflow. The collection is designed to validate the integrity of the system as implemented in the `AccountingEngineIntegrityTest` and `AdjustInventoryAction`.

## 📁 **Files Included**
- `ERP_Core_API_Tests.postman_collection.json` - Main collection with all API tests
- `ERP_Core_Postman_Environment.postman_environment.json` - Environment variables
- `POSTMAN_COLLECTION_README.md` - This documentation

## 🚀 **Quick Start**

### **Step 1: Import Files into Postman**
1. Open Postman
2. Click **Import** button
3. Select **File** tab
4. Import both files:
   - `ERP_Core_API_Tests.postman_collection.json`
   - `ERP_Core_Postman_Environment.postman_environment.json`

### **Step 2: Configure Environment**
1. Select "ERP Core API Environment" from the environment dropdown
2. Update `base_url` if your Laravel server runs on a different port:
   - Default: `http://localhost:8000/api`
   - Laragon: `http://project.test/api`

### **Step 3: Prepare Database**
Run these commands in your terminal:
```bash
cd backend
php artisan migrate:fresh --seed
```

### **Step 4: Run Tests in Order**

#### **Phase 1: Authentication**
1. **[AUTH-01] Login and Obtain Token** - Get your Bearer token
2. **[AUTH-02] Verify Token Validity** - Confirm authentication works

#### **Phase 2: Setup & Data Gathering**
3. **[SETUP-01] Get All Products** - Collect product IDs
4. **[SETUP-02] Get All Customers** - Collect customer IDs
5. **[SETUP-03] Get Warehouse Inventory** - Check initial stock levels

#### **Phase 3: Core Sales Testing**
6. **[SALES-01] Create Valid Sales Invoice (Credit)** - ⭐ **Main test**
7. **[SALES-02] Attempt Invalid Data** - Test validation (should fail)
8. **[SALES-03] Create Cash Sales Invoice** - Test cash payment flow
9. **[SALES-04] Update Sales Invoice Status** - Test status changes

#### **Phase 4: Verification**
10. **[INV-01] Check Inventory After Sale** - Verify stock adjustments
11. **[COA-01] Get Chart of Accounts Tree** - Verify account hierarchy
12. **[COA-02] Create New Account** - Test account creation
13. **[JOURNAL-01] Get Journal Entry** - Verify accounting entries
14. **[JOURNAL-02] List All Journal Entries** - Review all entries

## 🎯 **Key Testing Features**

### **✅ Automated Variable Setting**
- Tests automatically store IDs in environment variables
- No manual copying of IDs between requests
- Variables persist across test runs

### **✅ Comprehensive Assertions**
Each request includes tests for:
- HTTP status codes
- Response structure validation
- Business logic verification (totals, balances, etc.)
- Data integrity checks

### **✅ Success & Failure Scenarios**
- **Happy path**: Complete successful sales cycle
- **Error handling**: Invalid data validation
- **Edge cases**: Different payment types, status updates

### **✅ Integration Validation**
- **Inventory**: Verifies `AdjustInventoryAction` bulk updates
- **Accounting**: Confirms balanced journal entries from `CreateSalesJournalEntryAction`
- **Chart of Accounts**: Validates hierarchy and observer calculations

## 🔧 **Environment Variables Guide**

| Variable | Purpose | Auto-Set By | Default Value |
|----------|---------|-------------|---------------|
| `base_url` | API base URL | Manual | `http://localhost:8000/api` |
| `auth_token` | Bearer token | [AUTH-01] | *(empty)* |
| `customer_1_id` | Test customer ID | [SETUP-02] | *(empty)* |
| `product_1_id` | First product ID | [SETUP-01] | *(empty)* |
| `product_2_id` | Second product ID | [SETUP-01] | *(empty)* |
| `sales_invoice_id` | Sales invoice ID | [SALES-01] | *(empty)* |
| `journal_id` | Journal entry ID | [SALES-01] | *(empty)* |
| `warehouse_id` | Warehouse ID | Manual | `1` |

## 🧪 **Test Runner Usage**

### **Sequential Execution**
1. Use Postman's **Runner** feature
2. Select the collection
3. Choose "ERP Core API Environment"
4. Set delay between requests: 500ms
5. Run all requests in order

### **Individual Test Execution**
- Run requests individually for debugging
- Check **Test Results** tab for assertion details
- Use **Console** for detailed request/response logs

## 🚨 **Troubleshooting**

### **Authentication Issues**
- Ensure you've run `[AUTH-01]` first
- Check that `auth_token` variable is set
- Verify user credentials exist in seeded database

### **422 Validation Errors**
- Check that setup requests ([SETUP-01], [SETUP-02]) completed successfully
- Verify environment variables contain valid IDs
- Ensure database is properly seeded

### **500 Server Errors**
- Check Laravel logs: `storage/logs/laravel.log`
- Verify database migrations are current
- Confirm all required services are registered in `AppServiceProvider`

### **Test Failures**
- Run `php artisan test --filter=AccountingEngineIntegrityTest` to verify backend
- Check that `AdjustInventoryAction` uses parameter binding (not NOW())
- Ensure `ChartOfAccountObserver` is properly disabled in tests

## 📊 **Expected Results**

### **Successful Sales Cycle**
- ✅ Invoice created with status 201
- ✅ Inventory reduced by sold quantities
- ✅ Journal entry created with balanced debits/credits
- ✅ Proper account postings (A/R, Sales Revenue, COGS, Inventory)

### **Validation Tests**
- ❌ [SALES-02] should return 422 with validation errors
- ✅ All other requests should return 200/201

### **Data Integrity**
- ✅ Journal entries always balance (debits = credits)
- ✅ Inventory quantities never go negative (unless allowed)
- ✅ Account hierarchy maintains correct paths and depths

## 🔄 **Workflow Recommendations**

### **Development Testing**
1. Run full collection after code changes
2. Focus on [SALES-01] for core functionality
3. Use [JOURNAL-01] to verify accounting accuracy

### **Regression Testing**
1. Run setup requests to refresh test data
2. Execute sales cycle ([SALES-01] through [SALES-04])
3. Verify with inventory and journal checks

### **Performance Testing**
1. Use Postman Runner with multiple iterations
2. Monitor response times for bulk operations
3. Test concurrent requests for race conditions

## 📞 **Support**

If tests fail:
1. Check this README's troubleshooting section
2. Review `ERP_CORE_OPERATIONAL_GUIDE.md` for architecture details
3. Run `AccountingEngineIntegrityTest` to isolate backend issues
4. Check Laravel logs for server-side errors

---

**🎯 Remember**: This collection tests the complete ERP workflow from authentication through accounting. A passing collection confirms that your sales, inventory, and accounting systems are working together correctly!