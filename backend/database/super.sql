-- =================================================================================
-- SuperMart ERP Pro - النسخة النهائية المعدلة
-- التطبيع: 3NF (Third Normal Form)
-- المحرك: InnoDB
-- =================================================================================
SET NAMES 'utf8mb4';

-- =================================================================================
-- الوحدة 1: النظام الأساسي (System Core)
-- =================================================================================

-- الفروع والمستودعات
CREATE TABLE `branches` ( 
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `address` TEXT NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NULL,
    `manager_id` BIGINT UNSIGNED NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_branch_code` (`code`),
    FOREIGN KEY (`manager_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) COMMENT='الفروع (BranchesWarehouses.tsx)';

CREATE TABLE `warehouses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `location` TEXT NULL,
    `is_default` BOOLEAN NOT NULL DEFAULT FALSE,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE CASCADE,
    INDEX `idx_warehouse_branch` (`branch_id`),
    INDEX `idx_warehouses_deleted` (`deleted_at`)
) COMMENT='المستودعات (BranchesWarehouses.tsx)';

-- المستخدمون والموظفون
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `warehouse_id` BIGINT UNSIGNED NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `last_login` TIMESTAMP NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_user_email` (`email`),
    INDEX `idx_users_deleted` (`deleted_at`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE SET NULL
) COMMENT='المستخدمين (Employees.tsx, Login.tsx)';

CREATE TABLE `user_profiles` (
    `user_id` BIGINT UNSIGNED NOT NULL,
    `position` VARCHAR(100) NULL,
    `hire_date` DATE NULL,
    `salary` DECIMAL(15, 2) NULL,
    `emergency_contact` VARCHAR(100) NULL,
    `address` TEXT NULL,
    PRIMARY KEY (`user_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) COMMENT='ملفات المستخدمين (Employees.tsx)';

-- الأدوار والصلاحيات (التعديل 7: مجموعات الصلاحيات)
CREATE TABLE `roles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `description` TEXT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`)
) COMMENT='الأدوار (RolesPermissions.tsx)';

CREATE TABLE `permission_groups` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`)
) COMMENT='مجموعات الصلاحيات (RolesPermissions.tsx)';

CREATE TABLE `permissions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `group_id` BIGINT UNSIGNED NULL,
    `code` VARCHAR(100) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `module` VARCHAR(50) NOT NULL,
    `description` TEXT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_permission_module` (`module`),
    INDEX `idx_permission_group` (`group_id`),
    FOREIGN KEY (`group_id`) REFERENCES `permission_groups`(`id`) ON DELETE SET NULL
) COMMENT='الصلاحيات (RolesPermissions.tsx)';

CREATE TABLE `role_permission_groups` (
    `role_id` BIGINT UNSIGNED NOT NULL,
    `permission_group_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`role_id`, `permission_group_id`),
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`permission_group_id`) REFERENCES `permission_groups`(`id`) ON DELETE CASCADE
) COMMENT='منح مجموعات الصلاحيات للأدوار (RolesPermissions.tsx)';

CREATE TABLE `user_roles` (
    `user_id` BIGINT UNSIGNED NOT NULL,
    `role_id` BIGINT UNSIGNED NOT NULL,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`user_id`, `role_id`, `branch_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE CASCADE
) COMMENT='أدوار المستخدمين (RolesPermissions.tsx)';

-- جلسات العمل ومحاولات الدخول
CREATE TABLE `user_sessions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `session_token` VARCHAR(255) NOT NULL UNIQUE,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `expires_at` TIMESTAMP NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_session_token` (`session_token`)
) COMMENT='جلسات المستخدمين (Login.tsx)';

CREATE TABLE `login_attempts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `ip_address` VARCHAR(45) NULL,
    `is_successful` BOOLEAN NOT NULL DEFAULT FALSE,
    `attempt_time` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_login_username` (`username`),
    INDEX `idx_login_ip` (`ip_address`)
) COMMENT='محاولات الدخول (Login.tsx)';

-- =================================================================================
-- الوحدة 2: المنتجات والمخزون (التعديل 1: هيكل المنتجات والأسعار)
-- =================================================================================

-- التصنيفات والوحدات
CREATE TABLE `categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `parent_id` BIGINT UNSIGNED NULL,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `image_url` VARCHAR(255) NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
    INDEX `idx_category_parent` (`parent_id`),
    INDEX `idx_categories_deleted` (`deleted_at`)
) COMMENT='التصنيفات (InventoryManagement.tsx)';

CREATE TABLE `units` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `abbreviation` VARCHAR(10) NOT NULL UNIQUE,
    `is_base_unit` BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (`id`)
) COMMENT='وحدات القياس (InventoryManagement.tsx)';

-- المنتجات (بدون أسعار ووحدات)
CREATE TABLE `products` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sku` VARCHAR(100) NOT NULL UNIQUE,
    `barcode` VARCHAR(50) NULL UNIQUE,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `is_taxable` BOOLEAN NOT NULL DEFAULT TRUE,
    `is_trackable` BOOLEAN NOT NULL DEFAULT TRUE,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_product_sku` (`sku`),
    INDEX `idx_product_barcode` (`barcode`),
    INDEX `idx_product_category` (`category_id`),
    INDEX `idx_products_deleted` (`deleted_at`)
) COMMENT='المنتجات (InventoryManagement.tsx, ProductDetails.tsx)';

-- وحدات المنتجات (الجديد)
CREATE TABLE `product_units` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `unit_id` BIGINT UNSIGNED NOT NULL,
    `conversion_factor` DECIMAL(15, 4) NOT NULL DEFAULT 1,
    `is_base_unit` BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`unit_id`) REFERENCES `units`(`id`) ON DELETE RESTRICT,
    UNIQUE KEY `uq_product_unit` (`product_id`, `unit_id`)
) COMMENT='وحدات المنتجات ومعاملات التحويل';

-- أسعار المنتجات (الجديد)
CREATE TABLE `product_prices` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `unit_id` BIGINT UNSIGNED NOT NULL,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `cost_price` DECIMAL(15, 4) NOT NULL,
    `selling_price` DECIMAL(15, 4) NOT NULL,
    `min_price` DECIMAL(15, 4) NULL,
    `max_price` DECIMAL(15, 4) NULL,
    `effective_date` DATE NOT NULL DEFAULT (CURRENT_DATE),
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`unit_id`) REFERENCES `units`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_product_branch_unit_date` (`product_id`, `branch_id`, `unit_id`, `effective_date`),
    INDEX `idx_price_product` (`product_id`, `branch_id`)
) COMMENT='أسعار المنتجات حسب الفرع والوحدة';

CREATE TABLE `product_variants` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `sku` VARCHAR(100) NOT NULL UNIQUE,
    `attributes` JSON NOT NULL COMMENT '{color: "أحمر", size: "XL"}',
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    INDEX `idx_variant_product` (`product_id`)
) COMMENT='متغيرات المنتجات (ProductDetails.tsx)';

CREATE TABLE `product_images` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `image_url` VARCHAR(255) NOT NULL,
    `alt_text` VARCHAR(255) NULL,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_primary` BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE CASCADE,
    INDEX `idx_image_product` (`product_id`)
) COMMENT='صور المنتجات (ProductDetails.tsx)';

-- المخزون
CREATE TABLE `inventory` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `warehouse_id` BIGINT UNSIGNED NOT NULL,
    `quantity` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `reserved_quantity` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `available_quantity` DECIMAL(15, 4) GENERATED ALWAYS AS (quantity - reserved_quantity) STORED,
    `last_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_inventory_product_warehouse` (`product_id`, `variant_id`, `warehouse_id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE CASCADE,
    INDEX `idx_inventory_product` (`product_id`, `variant_id`),
    INDEX `idx_inventory_warehouse` (`warehouse_id`)
) COMMENT='المخزون الحالي (InventoryManagement.tsx)';

CREATE TABLE `inventory_movements` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `warehouse_id` BIGINT UNSIGNED NOT NULL,
    `movement_type` ENUM('purchase', 'sale', 'adjustment', 'transfer_in', 'transfer_out', 'return', 'waste') NOT NULL,
    `quantity` DECIMAL(15, 4) NOT NULL,
    `cost_price` DECIMAL(15, 4) NOT NULL,
    `reference_id` BIGINT UNSIGNED NULL,
    `reference_type` VARCHAR(50) NULL,
    `notes` TEXT NULL,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_movement_product` (`product_id`, `variant_id`),
    INDEX `idx_movement_type` (`movement_type`),
    INDEX `idx_movement_date` (`created_at`)
) COMMENT='حركات المخزون (InventoryManagement.tsx)';

-- الجرد (التعديل 4: تبسيط الجرد)
CREATE TABLE `stocktakes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `warehouse_id` BIGINT UNSIGNED NOT NULL,
    `reference_number` VARCHAR(50) NOT NULL UNIQUE,
    `start_date` DATETIME NOT NULL,
    `end_date` DATETIME NULL,
    `status` ENUM('draft', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'draft',
    `notes` TEXT NULL,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_stocktake_warehouse` (`warehouse_id`),
    INDEX `idx_stocktake_status` (`status`)
) COMMENT='خطط الجرد (StocktakeManagement.tsx)';

CREATE TABLE `stocktake_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `stocktake_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `system_quantity` DECIMAL(15, 4) NOT NULL,
    `counted_quantity` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `difference` DECIMAL(15, 4) GENERATED ALWAYS AS (counted_quantity - system_quantity) STORED,
    `adjustment_status` ENUM('pending', 'adjusted', 'skipped') NOT NULL DEFAULT 'pending',
    `adjustment_notes` TEXT NULL,
    `adjusted_by` BIGINT UNSIGNED NULL,
    `adjusted_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`stocktake_id`) REFERENCES `stocktakes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`adjusted_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_stocktake_item_product` (`product_id`, `variant_id`)
) COMMENT='عناصر الجرد (StocktakeExecution.tsx)';

-- تعديلات المخزون
CREATE TABLE `inventory_adjustments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference_number` VARCHAR(50) NOT NULL UNIQUE,
    `warehouse_id` BIGINT UNSIGNED NOT NULL,
    `adjustment_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `reason` TEXT NOT NULL,
    `status` ENUM('draft', 'approved', 'applied', 'cancelled') NOT NULL DEFAULT 'draft',
    `created_by` BIGINT UNSIGNED NOT NULL,
    `approved_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_adjustment_warehouse` (`warehouse_id`)
) COMMENT='تعديلات المخزون (StockAdjustments.tsx)';

CREATE TABLE `inventory_adjustment_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `adjustment_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `current_quantity` DECIMAL(15, 4) NOT NULL,
    `new_quantity` DECIMAL(15, 4) NOT NULL,
    `adjustment_quantity` DECIMAL(15, 4) NOT NULL,
    `reason` TEXT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`adjustment_id`) REFERENCES `inventory_adjustments`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    INDEX `idx_adjustment_item_product` (`product_id`, `variant_id`)
) COMMENT='عناصر تعديلات المخزون (StockAdjustments.tsx)';

-- تحويلات المخزون
CREATE TABLE `stock_transfers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `transfer_number` VARCHAR(50) NOT NULL UNIQUE,
    `from_warehouse_id` BIGINT UNSIGNED NOT NULL,
    `to_warehouse_id` BIGINT UNSIGNED NOT NULL,
    `transfer_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('draft', 'in_transit', 'received', 'cancelled') NOT NULL DEFAULT 'draft',
    `notes` TEXT NULL,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `received_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`from_warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`to_warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`received_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_transfer_warehouses` (`from_warehouse_id`, `to_warehouse_id`)
) COMMENT='تحويلات المخزون (StockTransfers.tsx)';

CREATE TABLE `stock_transfer_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `transfer_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `quantity` DECIMAL(15, 4) NOT NULL,
    `received_quantity` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`transfer_id`) REFERENCES `stock_transfers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    INDEX `idx_transfer_item_product` (`product_id`, `variant_id`)
) COMMENT='عناصر تحويلات المخزون (StockTransfers.tsx)';

-- =================================================================================
-- الوحدة 3: المبيعات ونقطة البيع (التعديل 2: تكلفة البيع، التعديل 6: جرد الكاشير)
-- =================================================================================

-- العملاء
CREATE TABLE `customers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_code` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NULL UNIQUE,
    `phone` VARCHAR(20) NULL UNIQUE,
    `address` TEXT NULL,
    `city` VARCHAR(100) NULL,
    `customer_type` ENUM('retail', 'wholesale', 'corporate') NOT NULL DEFAULT 'retail',
    `tax_id` VARCHAR(50) NULL,
    `credit_limit` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `current_balance` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `loyalty_points` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_customer_code` (`customer_code`),
    INDEX `idx_customer_name` (`name`),
    INDEX `idx_customer_email` (`email`),
    INDEX `idx_customers_deleted` (`deleted_at`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) COMMENT='العملاء (CustomersList.tsx)';

CREATE TABLE `customer_segments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `criteria` JSON NULL COMMENT 'معايير التقسيم',
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`)
) COMMENT='شرائح العملاء (CustomersList.tsx)';

CREATE TABLE `customer_segment_assignments` (
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `segment_id` BIGINT UNSIGNED NOT NULL,
    `assigned_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`customer_id`, `segment_id`),
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`segment_id`) REFERENCES `customer_segments`(`id`) ON DELETE CASCADE
) COMMENT='تخصيص شرائح العملاء (CustomersList.tsx)';

-- العروض الترويجية
CREATE TABLE `promotions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `promotion_type` ENUM('percentage', 'fixed_amount', 'buy_x_get_y', 'free_shipping') NOT NULL,
    `discount_value` DECIMAL(15, 2) NOT NULL,
    `min_purchase_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `start_date` DATETIME NOT NULL,
    `end_date` DATETIME NOT NULL,
    `usage_limit` INT UNSIGNED NULL,
    `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_promotion_dates` (`start_date`, `end_date`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) COMMENT='العروض الترويجية (PromotionsManagement.tsx)';

CREATE TABLE `promotion_products` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `promotion_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`promotion_id`) REFERENCES `promotions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE CASCADE,
    INDEX `idx_promotion_product` (`promotion_id`, `product_id`)
) COMMENT='المنتجات في العروض (PromotionsManagement.tsx)';

CREATE TABLE `promotion_customers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `promotion_id` BIGINT UNSIGNED NOT NULL,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`promotion_id`) REFERENCES `promotions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
    INDEX `idx_promotion_customer` (`promotion_id`, `customer_id`)
) COMMENT='العملاء المستهدفين بالعروض (PromotionsManagement.tsx)';

-- فواتير المبيعات
CREATE TABLE `sales_invoices` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `invoice_number` VARCHAR(50) NOT NULL UNIQUE,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `customer_id` BIGINT UNSIGNED NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `cash_register_id` BIGINT UNSIGNED NULL,
    `cash_register_session_id` BIGINT UNSIGNED NULL,
    `invoice_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `due_date` DATETIME NULL,
    `subtotal` DECIMAL(15, 2) NOT NULL,
    `tax_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `discount_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `shipping_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `grand_total` DECIMAL(15, 2) NOT NULL,
    `paid_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `due_amount` DECIMAL(15, 2) GENERATED ALWAYS AS (grand_total - paid_amount) STORED,
    `status` ENUM('draft', 'confirmed', 'paid', 'partially_paid', 'overdue', 'cancelled', 'returned') NOT NULL DEFAULT 'draft',
    `source` ENUM('pos', 'online', 'mobile', 'api') NOT NULL DEFAULT 'pos',
    `notes` TEXT NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`cash_register_session_id`) REFERENCES `cash_sessions`(`id`) ON DELETE SET NULL,
    INDEX `idx_invoice_number` (`invoice_number`),
    INDEX `idx_invoice_date` (`invoice_date`),
    INDEX `idx_invoice_status` (`status`),
    INDEX `idx_invoice_customer` (`customer_id`),
    INDEX `idx_invoice_session` (`cash_register_session_id`),
    INDEX `idx_sales_deleted` (`deleted_at`)
) COMMENT='فواتير المبيعات (SalesLog.tsx, CashierPOS.tsx)';

CREATE TABLE `sales_invoice_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sales_invoice_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `quantity` DECIMAL(15, 4) NOT NULL,
    `unit_price` DECIMAL(15, 4) NOT NULL,
    `discount_percent` DECIMAL(5, 2) NOT NULL DEFAULT 0,
    `discount_amount` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `tax_percent` DECIMAL(5, 2) NOT NULL DEFAULT 0,
    `tax_amount` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `total` DECIMAL(15, 4) NOT NULL,
    `cost_price` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `profit` DECIMAL(15, 4) GENERATED ALWAYS AS ((total - (quantity * cost_price))) STORED,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`sales_invoice_id`) REFERENCES `sales_invoices`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    INDEX `idx_invoice_item_product` (`product_id`, `variant_id`)
) COMMENT='تفاصيل فواتير المبيعات (SalesLog.tsx, CashierPOS.tsx)';

CREATE TABLE `sales_invoice_promotions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sales_invoice_id` BIGINT UNSIGNED NOT NULL,
    `promotion_id` BIGINT UNSIGNED NOT NULL,
    `discount_amount` DECIMAL(15, 2) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`sales_invoice_id`) REFERENCES `sales_invoices`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`promotion_id`) REFERENCES `promotions`(`id`) ON DELETE RESTRICT,
    INDEX `idx_invoice_promotion` (`sales_invoice_id`, `promotion_id`)
) COMMENT='العروض المطبقة على الفواتير (SalesLog.tsx)';

-- نقطة البيع (التعديل 5: توحيد الصناديق، التعديل 6: جرد الكاشير)
CREATE TABLE `cash_registers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `account_id` BIGINT UNSIGNED NOT NULL,
    `currency_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`currency_id`) REFERENCES `currencies`(`id`) ON DELETE RESTRICT,
    INDEX `idx_register_branch` (`branch_id`)
) COMMENT='الصناديق النقدية (CashierPOS.tsx)';

CREATE TABLE `cash_sessions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `cash_register_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `opening_balance` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `closing_balance` DECIMAL(15, 2) NULL,
    `system_calculated_cash` DECIMAL(15, 2) NULL,
    `difference` DECIMAL(15, 2) GENERATED ALWAYS AS (IFNULL(closing_balance, 0) - IFNULL(system_calculated_cash, 0)) STORED,
    `status` ENUM('open', 'closed', 'pending_verification') NOT NULL DEFAULT 'open',
    `session_start` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `session_end` TIMESTAMP NULL,
    `notes` TEXT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_session_register` (`cash_register_id`),
    INDEX `idx_session_user` (`user_id`)
) COMMENT='جلسات الصندوق النقدي (CashierPOS.tsx)';

CREATE TABLE `cash_movements` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `cash_register_id` BIGINT UNSIGNED NOT NULL,
    `movement_type` ENUM('deposit', 'withdrawal', 'transfer_in', 'transfer_out') NOT NULL,
    `amount` DECIMAL(15, 2) NOT NULL,
    `reference_number` VARCHAR(100) NULL,
    `description` TEXT NULL,
    `movement_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_by` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_movement_register` (`cash_register_id`),
    INDEX `idx_movement_type` (`movement_type`),
    INDEX `idx_movement_date` (`movement_date`)
) COMMENT='حركات الخزينة (TreasuryManagement.tsx)';

-- =================================================================================
-- الوحدة 4: المشتريات والموردين
-- =================================================================================

-- الموردون
CREATE TABLE `suppliers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `supplier_code` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(100) NOT NULL,
    `contact_person` VARCHAR(100) NULL,
    `email` VARCHAR(100) NULL,
    `phone` VARCHAR(20) NULL,
    `address` TEXT NULL,
    `tax_id` VARCHAR(50) NULL,
    `payment_terms` VARCHAR(100) NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_supplier_code` (`supplier_code`),
    INDEX `idx_supplier_name` (`name`),
    INDEX `idx_suppliers_deleted` (`deleted_at`)
) COMMENT='الموردون (Suppliers.tsx)';

CREATE TABLE `supplier_contacts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `supplier_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `position` VARCHAR(100) NULL,
    `email` VARCHAR(100) NULL,
    `phone` VARCHAR(20) NULL,
    `is_primary` BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE CASCADE,
    INDEX `idx_contact_supplier` (`supplier_id`)
) COMMENT('جهات اتصال الموردين (Suppliers.tsx)');

CREATE TABLE `supplier_products` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `supplier_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `sku` VARCHAR(100) NULL,
    `cost_price` DECIMAL(15, 4) NOT NULL,
    `min_order_quantity` DECIMAL(15, 4) NOT NULL DEFAULT 1,
    `lead_time_days` INT UNSIGNED NULL,
    `is_preferred` BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    INDEX `idx_supplier_product` (`supplier_id`, `product_id`)
) COMMENT='منتجات الموردين (Suppliers.tsx)';

-- طلبات الشراء
CREATE TABLE `purchase_orders` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_number` VARCHAR(50) NOT NULL UNIQUE,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `supplier_id` BIGINT UNSIGNED NOT NULL,
    `warehouse_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `order_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `expected_date` DATETIME NULL,
    `status` ENUM('draft', 'sent', 'confirmed', 'partial', 'received', 'cancelled') NOT NULL DEFAULT 'draft',
    `subtotal` DECIMAL(15, 2) NOT NULL,
    `tax_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `discount_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `shipping_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `grand_total` DECIMAL(15, 2) NOT NULL,
    `notes` TEXT NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_po_number` (`order_number`),
    INDEX `idx_po_supplier` (`supplier_id`),
    INDEX `idx_po_status` (`status`),
    INDEX `idx_purchases_deleted` (`deleted_at`)
) COMMENT='طلبات الشراء (PurchaseInvoice.tsx)';

CREATE TABLE `purchase_order_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `quantity` DECIMAL(15, 4) NOT NULL,
    `received_quantity` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `unit_price` DECIMAL(15, 4) NOT NULL,
    `discount_percent` DECIMAL(5, 2) NOT NULL DEFAULT 0,
    `discount_amount` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `tax_percent` DECIMAL(5, 2) NOT NULL DEFAULT 0,
    `tax_amount` DECIMAL(15, 4) NOT NULL DEFAULT 0,
    `total` DECIMAL(15, 4) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`order_id`) REFERENCES `purchase_orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    INDEX `idx_po_item_product` (`product_id`, `variant_id`)
) COMMENT='تفاصيل طلبات الشراء (PurchaseInvoice.tsx)';

-- استلام البضائع
CREATE TABLE `goods_receipts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `receipt_number` VARCHAR(50) NOT NULL UNIQUE,
    `purchase_order_id` BIGINT UNSIGNED NULL,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `warehouse_id` BIGINT UNSIGNED NOT NULL,
    `supplier_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `receipt_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('draft', 'completed', 'cancelled') NOT NULL DEFAULT 'draft',
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_gr_number` (`receipt_number`),
    INDEX `idx_gr_po` (`purchase_order_id`)
) COMMENT='استلام البضائع (PurchaseInvoice.tsx)';

CREATE TABLE `goods_receipt_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `receipt_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `variant_id` BIGINT UNSIGNED NULL,
    `quantity` DECIMAL(15, 4) NOT NULL,
    `unit_cost` DECIMAL(15, 4) NOT NULL,
    `batch_number` VARCHAR(50) NULL,
    `expiry_date` DATE NULL,
    `notes` TEXT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`receipt_id`) REFERENCES `goods_receipts`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    INDEX `idx_gr_item_product` (`product_id`, `variant_id`)
) COMMENT='تفاصيل استلام البضائع (PurchaseInvoice.tsx)';

-- =================================================================================
-- الوحدة 5: المحاسبة والمالية
-- =================================================================================

-- دليل الحسابات
CREATE TABLE `chart_of_accounts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `account_code` VARCHAR(20) NOT NULL UNIQUE,
    `account_name` VARCHAR(100) NOT NULL,
    `parent_id` BIGINT UNSIGNED NULL,
    `account_type` ENUM('asset', 'liability', 'equity', 'revenue', 'expense') NOT NULL,
    `account_category` VARCHAR(50) NOT NULL,
    `is_control_account` BOOLEAN NOT NULL DEFAULT FALSE,
    `is_bank_account` BOOLEAN NOT NULL DEFAULT FALSE,
    `bank_account_number` VARCHAR(50) NULL,
    `bank_name` VARCHAR(100) NULL,
    `currency_id` BIGINT UNSIGNED NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`parent_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`currency_id`) REFERENCES `currencies`(`id`) ON DELETE SET NULL,
    INDEX `idx_account_code` (`account_code`),
    INDEX `idx_account_type` (`account_type`)
) COMMENT='دليل الحسابات (ChartOfAccounts.tsx)';

CREATE TABLE `account_balances` (
    `account_id` BIGINT UNSIGNED NOT NULL,
    `currency_id` BIGINT UNSIGNED NOT NULL,
    `balance` DECIMAL(18, 4) NOT NULL DEFAULT 0.0000,
    `last_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`account_id`, `currency_id`),
    FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`currency_id`) REFERENCES `currencies`(`id`) ON DELETE CASCADE
) COMMENT='أرصدة الحسابات (ChartOfAccounts.tsx)';

-- العملات
CREATE TABLE `currencies` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(5) NOT NULL UNIQUE,
    `name` VARCHAR(50) NOT NULL,
    `symbol` VARCHAR(10) NOT NULL,
    `is_default` BOOLEAN NOT NULL DEFAULT FALSE,
    `exchange_rate` DECIMAL(18, 8) NOT NULL DEFAULT 1.00000000,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    INDEX `idx_currency_code` (`code`)
) COMMENT='العملات (SystemSettings.tsx)';

-- القيود المحاسبية
CREATE TABLE `journal_entries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `entry_number` VARCHAR(50) NOT NULL UNIQUE,
    `entry_date` DATE NOT NULL,
    `description` TEXT NOT NULL,
    `currency_id` BIGINT UNSIGNED NOT NULL,
    `exchange_rate` DECIMAL(18, 8) NOT NULL DEFAULT 1.00000000,
    `total_debit` DECIMAL(18, 4) NOT NULL DEFAULT 0.0000,
    `total_credit` DECIMAL(18, 4) NOT NULL DEFAULT 0.0000,
    `status` ENUM('draft', 'posted', 'cancelled') NOT NULL DEFAULT 'draft',
    `posted_at` TIMESTAMP NULL,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `source_type` VARCHAR(64) NULL,
    `source_id` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`currency_id`) REFERENCES `currencies`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_entry_number` (`entry_number`),
    INDEX `idx_entry_date` (`entry_date`),
    INDEX `idx_entry_status` (`status`)
) COMMENT='القيود المحاسبية (JournalEntries.tsx)';

CREATE TABLE `journal_entry_lines` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `entry_id` BIGINT UNSIGNED NOT NULL,
    `account_id` BIGINT UNSIGNED NOT NULL,
    `line_no` INT UNSIGNED NOT NULL,
    `description` TEXT NULL,
    `debit_amount` DECIMAL(18, 4) NOT NULL DEFAULT 0.0000,
    `credit_amount` DECIMAL(18, 4) NOT NULL DEFAULT 0.0000,
    `branch_id` BIGINT UNSIGNED NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`entry_id`) REFERENCES `journal_entries`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    INDEX `idx_line_entry` (`entry_id`),
    INDEX `idx_line_account` (`account_id`)
) COMMENT='تفاصيل القيود المحاسبية (JournalEntries.tsx)';

-- سندات القبض والصرف
CREATE TABLE `payment_vouchers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `voucher_number` VARCHAR(50) NOT NULL UNIQUE,
    `voucher_type` ENUM('receipt', 'payment') NOT NULL,
    `voucher_date` DATE NOT NULL,
    `amount` DECIMAL(15, 2) NOT NULL,
    `currency_id` BIGINT UNSIGNED NOT NULL,
    `exchange_rate` DECIMAL(18, 8) NOT NULL DEFAULT 1.00000000,
    `payee_name` VARCHAR(255) NULL,
    `payment_method` ENUM('cash', 'bank_transfer', 'cheque', 'credit_card') NOT NULL,
    `reference_number` VARCHAR(100) NULL,
    `account_id` BIGINT UNSIGNED NOT NULL,
    `description` TEXT NULL,
    `status` ENUM('draft', 'approved', 'paid', 'cancelled') NOT NULL DEFAULT 'draft',
    `created_by` BIGINT UNSIGNED NOT NULL,
    `approved_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`currency_id`) REFERENCES `currencies`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_voucher_number` (`voucher_number`),
    INDEX `idx_voucher_date` (`voucher_date`),
    INDEX `idx_voucher_type` (`voucher_type`)
) COMMENT='سندات القبض والصرف (PaymentVouchers.tsx)';

-- المصروفات والإيرادات
CREATE TABLE `expense_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `account_id` BIGINT UNSIGNED NOT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE RESTRICT,
    INDEX `idx_expense_category_account` (`account_id`)
) COMMENT('تصنيفات المصروفات (ExpensesManagement.tsx)');

CREATE TABLE `expenses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `expense_number` VARCHAR(50) NOT NULL UNIQUE,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `amount` DECIMAL(15, 2) NOT NULL,
    `currency_id` BIGINT UNSIGNED NOT NULL,
    `exchange_rate` DECIMAL(18, 8) NOT NULL DEFAULT 1.00000000,
    `expense_date` DATE NOT NULL,
    `description` TEXT NULL,
    `receipt_number` VARCHAR(100) NULL,
    `status` ENUM('draft', 'approved', 'paid', 'cancelled') NOT NULL DEFAULT 'draft',
    `created_by` BIGINT UNSIGNED NOT NULL,
    `approved_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`category_id`) REFERENCES `expense_categories`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`currency_id`) REFERENCES `currencies`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_expense_number` (`expense_number`),
    INDEX `idx_expense_date` (`expense_date`),
    INDEX `idx_expense_category` (`category_id`)
) COMMENT='المصروفات (ExpensesManagement.tsx)';

-- =================================================================================
-- الوحدة 6: الذمم والتحصيل
-- =================================================================================

-- الذمم المدينة
CREATE TABLE `receivables` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `sales_invoice_id` BIGINT UNSIGNED NOT NULL,
    `amount` DECIMAL(15, 2) NOT NULL,
    `paid_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `due_amount` DECIMAL(15, 2) GENERATED ALWAYS AS (amount - paid_amount) STORED,
    `due_date` DATE NOT NULL,
    `status` ENUM('pending', 'partial', 'paid', 'overdue', 'bad_debt') NOT NULL DEFAULT 'pending',
    `last_reminder_date` DATE NULL,
    `reminder_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `notes` TEXT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`sales_invoice_id`) REFERENCES `sales_invoices`(`id`) ON DELETE CASCADE,
    INDEX `idx_receivable_customer` (`customer_id`),
    INDEX `idx_receivable_due_date` (`due_date`),
    INDEX `idx_receivable_status` (`status`)
) COMMENT='الذمم المدينة (ReceivablesDashboard.tsx)';

CREATE TABLE `receivable_transactions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `receivable_id` BIGINT UNSIGNED NOT NULL,
    `transaction_type` ENUM('payment', 'adjustment', 'write_off') NOT NULL,
    `amount` DECIMAL(15, 2) NOT NULL,
    `transaction_date` DATE NOT NULL,
    `reference_number` VARCHAR(100) NULL,
    `notes` TEXT NULL,
    `created_by` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`receivable_id`) REFERENCES `receivables`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_transaction_receivable` (`receivable_id`),
    INDEX `idx_transaction_date` (`transaction_date`)
) COMMENT='معاملات الذمم (AccountStatements.tsx)';

-- أتمتة التحصيل
CREATE TABLE `collection_rules` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `days_overdue` INT UNSIGNED NOT NULL,
    `action_type` ENUM('reminder', 'block_sales', 'write_off') NOT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    INDEX `idx_rule_days` (`days_overdue`)
) COMMENT='قواعد التحصيل (CollectionAutomation.tsx)';

CREATE TABLE `collection_runs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `rule_id` BIGINT UNSIGNED NOT NULL,
    `run_date` DATE NOT NULL,
    `customers_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `success_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `status` ENUM('pending', 'running', 'completed', 'failed') NOT NULL DEFAULT 'pending',
    `notes` TEXT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`rule_id`) REFERENCES `collection_rules`(`id`) ON DELETE RESTRICT,
    INDEX `idx_run_date` (`run_date`),
    INDEX `idx_run_status` (`status`)
) COMMENT='عمليات التحصيل (CollectionAutomation.tsx)';

-- =================================================================================
-- الوحدة 7: التسويق
-- =================================================================================

-- الحملات التسويقية
CREATE TABLE `marketing_campaigns` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `campaign_type` ENUM('email', 'sms', 'push_notification', 'discount') NOT NULL,
    `start_date` DATETIME NOT NULL,
    `end_date` DATETIME NOT NULL,
    `target_segment_id` BIGINT UNSIGNED NULL,
    `budget` DECIMAL(15, 2) NULL,
    `status` ENUM('draft', 'active', 'completed', 'cancelled') NOT NULL DEFAULT 'draft',
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`target_segment_id`) REFERENCES `customer_segments`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_campaign_dates` (`start_date`, `end_date`),
    INDEX `idx_campaign_status` (`status`)
) COMMENT='الحملات التسويقية (MarketingCampaigns.tsx)');

CREATE TABLE `campaign_audience` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `campaign_id` BIGINT UNSIGNED NOT NULL,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `sent_at` TIMESTAMP NULL,
    `opened_at` TIMESTAMP NULL,
    `clicked_at` TIMESTAMP NULL,
    `converted_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`campaign_id`) REFERENCES `marketing_campaigns`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
    INDEX `idx_audience_campaign` (`campaign_id`),
    INDEX `idx_audience_customer` (`customer_id`)
) COMMENT='جمهور الحملة (MarketingCampaigns.tsx)';

-- =================================================================================
-- الوحدة 8: التقارير
-- =================================================================================

-- التقارير
CREATE TABLE `reports` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `report_type` ENUM('sales', 'inventory', 'financial', 'customer', 'custom') NOT NULL,
    `query` TEXT NOT NULL,
    `parameters` JSON NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_report_type` (`report_type`)
) COMMENT='التقارير (Reports.tsx)');

CREATE TABLE `report_executions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `report_id` BIGINT UNSIGNED NOT NULL,
    `parameters` JSON NULL,
    `execution_time` DECIMAL(10, 2) NULL,
    `rows_count` INT UNSIGNED NULL,
    `file_path` VARCHAR(255) NULL,
    `executed_by` BIGINT UNSIGNED NOT NULL,
    `executed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`report_id`) REFERENCES `reports`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`executed_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    INDEX `idx_execution_report` (`report_id`),
    INDEX `idx_execution_date` (`executed_at`)
) COMMENT='تنفيذات التقارير (Reports.tsx)';

-- تقارير نهاية اليوم
CREATE TABLE `end_of_day_reports` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `branch_id` BIGINT UNSIGNED NOT NULL,
    `report_date` DATE NOT NULL,
    `sales_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `sales_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `cash_sales` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `card_sales` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `credit_sales` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `returns_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `returns_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `expenses_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `cash_in_hand` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `system_calculated_cash` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `difference` DECIMAL(15, 2) NOT NULL DEFAULT 0,
    `notes` TEXT NULL,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
    UNIQUE KEY `uq_eod_branch_date` (`branch_id`, `report_date`),
    INDEX `idx_eod_date` (`report_date`)
) COMMENT='تقارير نهاية اليوم (EndOfDayReport.tsx)';

-- =================================================================================
-- الوحدة 9: الضرائب
-- =================================================================================

-- الضرائب
CREATE TABLE `taxes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `rate` DECIMAL(5, 2) NOT NULL,
    `tax_type` ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage',
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    INDEX `idx_tax_rate` (`rate`)
) COMMENT='الضرائب (Taxes.tsx)');

CREATE TABLE `tax_rules` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `tax_id` BIGINT UNSIGNED NOT NULL,
    `category_id` BIGINT UNSIGNED NULL,
    `product_id` BIGINT UNSIGNED NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`tax_id`) REFERENCES `taxes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    INDEX `idx_rule_tax` (`tax_id`),
    INDEX `idx_rule_category` (`category_id`),
    INDEX `idx_rule_product` (`product_id`)
) COMMENT='قواعد الضرائب (Taxes.tsx)');

-- =================================================================================
-- الوحدة 10: الإعدادات
-- =================================================================================

-- إعدادات النظام
CREATE TABLE `system_settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT NOT NULL,
    `setting_type` ENUM('string', 'number', 'boolean', 'json') NOT NULL DEFAULT 'string',
    `description` TEXT NULL,
    `is_encrypted` BOOLEAN NOT NULL DEFAULT FALSE,
    `updated_by` BIGINT UNSIGNED NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_setting_key` (`setting_key`)
) COMMENT='إعدادات النظام (SystemSettings.tsx)';

-- ملف الشركة
CREATE TABLE `company_profiles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `logo_url` VARCHAR(255) NULL,
    `address` TEXT NULL,
    `phone` VARCHAR(20) NULL,
    `email` VARCHAR(100) NULL,
    `website` VARCHAR(100) NULL,
    `tax_id` VARCHAR(50) NULL,
    `currency_id` BIGINT UNSIGNED NOT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`currency_id`) REFERENCES `currencies`(`id`) ON DELETE RESTRICT
) COMMENT='ملف الشركة (SystemSettings.tsx)';

-- =================================================================================
-- إدخال البيانات الأولية لمجموعات الصلاحيات
-- =================================================================================
INSERT INTO `permission_groups` (`name`, `description`) VALUES
('إدارة المبيعات', 'صلاحيات متعلقة بعمليات البيع'),
('إدارة المخزون', 'صلاحيات متعلقة بإدارة المخزون'),
('إدارة المشتريات', 'صلاحيات متعلقة بعمليات الشراء'),
('إدارة المالية', 'صلاحيات متعلقة بالعمليات المالية'),
('إدارة العملاء', 'صلاحيات متعلقة بإدارة العملاء'),
('إدارة التقارير', 'صلاحيات متعلقة بالتقارير'),
('إدارة النظام', 'صلاحيات متعلقة بإعدادات النظام');

-- =================================================================================
-- نهاية قاعدة البيانات
-- =================================================================================