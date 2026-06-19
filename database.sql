-- =============================================
-- نظام إدارة الإيرادات والمصروفات
-- ملف إنشاء قاعدة البيانات
-- =============================================

-- 1. إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS accounting_system 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- 2. استخدام قاعدة البيانات
USE accounting_system;

-- 3. إنشاء جدول المعاملات
CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type ENUM('income', 'expense') NOT NULL COMMENT 'نوع المعاملة: إيراد أو مصروف',
    description VARCHAR(255) NOT NULL COMMENT 'وصف المعاملة',
    amount DECIMAL(15,2) NOT NULL COMMENT 'المبلغ',
    category VARCHAR(100) NOT NULL COMMENT 'التصنيف',
    transaction_date DATE NOT NULL COMMENT 'تاريخ المعاملة',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'تاريخ الإنشاء',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'تاريخ آخر تعديل',
    
    -- فهارس لتحسين الأداء
    INDEX idx_type (type),
    INDEX idx_date (transaction_date),
    INDEX idx_category (category),
    INDEX idx_created (created_at)
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='جدول المعاملات المالية';


-- =============================================
-- (اختياري) جداول إضافية للمستقبل
-- =============================================

-- جدول المستخدمين (لإضافة نظام تسجيل دخول لاحقاً)
/*
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    
    INDEX idx_username (username),
    INDEX idx_email (email)
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/


-- جدول سجل التدقيق (لتتبع التعديلات)
/*
CREATE TABLE IF NOT EXISTS audit_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    action ENUM('INSERT', 'UPDATE', 'DELETE') NOT NULL,
    table_name VARCHAR(50) NOT NULL,
    record_id INT,
    old_values JSON,
    new_values JSON,
    user_id INT,
    ip_address VARCHAR(45),
    performed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_table (table_name),
    INDEX idx_user (user_id),
    INDEX idx_date (performed_at)
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/


-- =============================================
-- بيانات تجريبية (اختيارية - للاختبار)
-- =============================================

/*
-- إضافة بعض البيانات التجريبية للاختبار
INSERT INTO transactions (type, description, amount, category, transaction_date) VALUES
('income', 'راتب شهري', 5000.00, 'راتب', '2026-06-01'),
('income', 'مبيعات منتجات', 2500.00, 'مبيعات', '2026-06-05'),
('expense', 'إيجار المكتب', 1500.00, 'إيجار', '2026-06-01'),
('expense', 'فاتورة كهرباء', 300.00, 'فواتير', '2026-06-10'),
('expense', 'مواصلات', 200.00, 'مواصلات', '2026-06-15'),
('income', 'استثمار', 1000.00, 'استثمار', '2026-06-18'),
('expense', 'طعام', 400.00, 'طعام', '2026-06-19');
*/