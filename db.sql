-- إنشاء قاعدة البيانات (اختياري - يمكنك فك التعليق إذا كنت تنشئها لأول مرة)
-- CREATE DATABASE IF NOT EXISTS coming_soon_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE coming_soon_db;

-- 1. جدول الإعدادات العامة (Settings)
-- هذا الجدول مخصص لتخزين النصوص وتاريخ العداد التنازلي لسهولة التعديل من قاعدة البيانات
CREATE TABLE IF NOT EXISTS `site_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(50) NOT NULL UNIQUE, -- مفتاح الإعداد (مثل: site_title)
    `setting_value` TEXT,                       -- قيمة الإعداد
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. جدول المشتركين (Subscribers)
-- لتخزين رسائل البريد الإلكتروني للزوار المهتمين بالإطلاق
CREATE TABLE IF NOT EXISTS `subscribers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `status` ENUM('active', 'unsubscribed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- إضافة البيانات التجريبية (Sample Data)
-- ---------------------------------------------------------

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('main_title', 'موقعنا الجديد قادم قريباً'),
('short_description', 'نحن نعمل بجد لإطلاق منصتنا الجديدة. اشترك في قائمتنا البريدية لتصلك آخر التحديثات فور الانطلاق!'),
('countdown_target', '2024-12-31 23:59:59'), -- تاريخ انتهاء العداد التنازلي
('footer_text', 'جميع الحقوق محفوظة © 2024');

-- إضافة مشترك تجريبي
INSERT INTO `subscribers` (`email`) VALUES 
('example@domain.com');

-- ---------------------------------------------------------
-- ملاحظات تقنية:
-- استخدام utf8mb4 يدعم اللغة العربية بشكل كامل.
-- تم استخدام UNIQUE على مفتاح الإعدادات لمنع التكرار.
-- العداد التنازلي يُخزن كـ String أو Timestamp ويتم معالجته برمجياً.
-- ---------------------------------------------------------