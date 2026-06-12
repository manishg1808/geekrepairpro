USE `geekrepairpro`;

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `brands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `origin` varchar(80) DEFAULT '',
  `website` varchar(255) DEFAULT '',
  `color` varchar(30) DEFAULT 'navy',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `product_import_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `import_mode` varchar(30) NOT NULL DEFAULT 'upsert',
  `added_count` int(11) NOT NULL DEFAULT 0,
  `updated_count` int(11) NOT NULL DEFAULT 0,
  `skipped_count` int(11) NOT NULL DEFAULT 0,
  `error_count` int(11) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'success',
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `categories`
  ADD COLUMN IF NOT EXISTS `icon` varchar(80) DEFAULT 'ri-printer-line' AFTER `description`,
  ADD COLUMN IF NOT EXISTS `image_url` varchar(255) DEFAULT '' AFTER `icon`,
  ADD COLUMN IF NOT EXISTS `color` varchar(30) DEFAULT 'navy' AFTER `image_url`,
  ADD COLUMN IF NOT EXISTS `active` tinyint(1) NOT NULL DEFAULT 1 AFTER `color`,
  ADD COLUMN IF NOT EXISTS `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER `created_at`;

ALTER TABLE `products`
  ADD COLUMN IF NOT EXISTS `brand` varchar(100) DEFAULT NULL AFTER `slug`,
  ADD COLUMN IF NOT EXISTS `model` varchar(100) DEFAULT '' AFTER `brand`,
  ADD COLUMN IF NOT EXISTS `brand_id` int(11) DEFAULT NULL AFTER `model`,
  ADD COLUMN IF NOT EXISTS `stock` int(11) NOT NULL DEFAULT 0 AFTER `old_price`,
  ADD COLUMN IF NOT EXISTS `badge` varchar(60) DEFAULT '' AFTER `stock`,
  ADD COLUMN IF NOT EXISTS `meta_title` varchar(255) DEFAULT '' AFTER `specifications`,
  ADD COLUMN IF NOT EXISTS `meta_description` text DEFAULT NULL AFTER `meta_title`,
  ADD COLUMN IF NOT EXISTS `meta_keywords` varchar(255) DEFAULT '' AFTER `meta_description`,
  ADD COLUMN IF NOT EXISTS `status` varchar(20) NOT NULL DEFAULT 'active' AFTER `meta_keywords`,
  ADD COLUMN IF NOT EXISTS `image_icon` varchar(80) DEFAULT 'ri-printer-fill' AFTER `status`,
  ADD COLUMN IF NOT EXISTS `top_pick` tinyint(1) DEFAULT 0 AFTER `image_url`,
  ADD COLUMN IF NOT EXISTS `featured` tinyint(1) DEFAULT 0 AFTER `top_pick`,
  ADD COLUMN IF NOT EXISTS `is_featured` tinyint(1) NOT NULL DEFAULT 0 AFTER `featured`,
  ADD COLUMN IF NOT EXISTS `is_sale` tinyint(1) NOT NULL DEFAULT 0 AFTER `is_featured`,
  ADD COLUMN IF NOT EXISTS `is_out_of_stock` tinyint(1) NOT NULL DEFAULT 0 AFTER `is_sale`,
  ADD COLUMN IF NOT EXISTS `is_related` tinyint(1) DEFAULT 0 AFTER `is_out_of_stock`,
  ADD COLUMN IF NOT EXISTS `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() AFTER `created_at`;

ALTER TABLE `products`
  MODIFY COLUMN `old_price` decimal(10,2) NULL DEFAULT NULL;

UPDATE `products` p
LEFT JOIN `brands` b ON b.`id` = p.`brand_id`
SET
  p.`brand` = COALESCE(NULLIF(p.`brand`, ''), b.`name`, ''),
  p.`brand_id` = COALESCE(p.`brand_id`, b.`id`),
  p.`is_featured` = IF(COALESCE(p.`featured`, 0) = 1 OR COALESCE(p.`top_pick`, 0) = 1, 1, 0),
  p.`is_sale` = IF(COALESCE(p.`old_price`, 0) > p.`price`, 1, 0),
  p.`is_out_of_stock` = IF(COALESCE(p.`stock`, 0) <= 0 OR p.`status` <> 'active', 1, 0);

UPDATE `products`
SET `old_price` = NULL
WHERE `old_price` = 0;

ALTER TABLE `orders`
  MODIFY COLUMN `order_no` varchar(60) NULL,
  MODIFY COLUMN `product_name` varchar(220) NOT NULL DEFAULT '',
  MODIFY COLUMN `order_date` date NULL DEFAULT NULL;

ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `order_number` varchar(60) DEFAULT NULL AFTER `id`,
  ADD COLUMN IF NOT EXISTS `customer_email` varchar(160) DEFAULT '' AFTER `customer_name`,
  ADD COLUMN IF NOT EXISTS `customer_phone` varchar(40) DEFAULT '' AFTER `customer_email`,
  ADD COLUMN IF NOT EXISTS `zip_code` varchar(20) DEFAULT '' AFTER `zip`,
  ADD COLUMN IF NOT EXISTS `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00 AFTER `amount`,
  ADD COLUMN IF NOT EXISTS `payment_status` varchar(20) NOT NULL DEFAULT 'Pending' AFTER `payment_method`,
  ADD COLUMN IF NOT EXISTS `order_status` varchar(20) NOT NULL DEFAULT 'Pending' AFTER `status`;

UPDATE `orders`
SET
  `order_number` = COALESCE(NULLIF(`order_number`, ''), NULLIF(`order_no`, ''), CONCAT('ORD-', `id`)),
  `customer_email` = COALESCE(NULLIF(`customer_email`, ''), `email`, ''),
  `customer_phone` = COALESCE(NULLIF(`customer_phone`, ''), `phone`, ''),
  `zip_code` = COALESCE(NULLIF(`zip_code`, ''), `zip`, ''),
  `total_amount` = IF(`total_amount` > 0, `total_amount`, `amount`),
  `payment_status` = COALESCE(NULLIF(`payment_status`, ''), 'Pending'),
  `order_status` = CASE LOWER(COALESCE(`status`, 'pending'))
    WHEN 'pending' THEN 'Pending'
    WHEN 'shipped' THEN 'Processing'
    WHEN 'delivered' THEN 'Completed'
    WHEN 'cancelled' THEN 'Cancelled'
    ELSE COALESCE(NULLIF(`order_status`, ''), 'Pending')
  END;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `order_items`
  ADD COLUMN IF NOT EXISTS `product_name` varchar(255) DEFAULT NULL AFTER `product_id`;

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `price`, `quantity`)
SELECT o.`id`, NULL, o.`product_name`, o.`total_amount`, 1
FROM `orders` o
WHERE o.`product_name` <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `order_items` oi WHERE oi.`order_id` = o.`id`
  );

CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admins` (`email`, `password`, `name`)
SELECT au.`username`, au.`password_hash`, COALESCE(NULLIF(au.`role`, ''), 'Admin')
FROM `admin_users` au
WHERE NOT EXISTS (
  SELECT 1 FROM `admins` a WHERE a.`email` = au.`username`
);

INSERT INTO `admins` (`email`, `password`, `name`) VALUES
('support@geekrepairpro.com', '$2y$10$W6K.jcmF3KWj54YxqgTu.OKGyEwzOZm8u5seoM.wrfEmDiy4q19N2', 'GeekRepairPro Admin')
ON DUPLICATE KEY UPDATE
  `password` = VALUES(`password`),
  `name` = VALUES(`name`);

DELETE FROM `admins`
WHERE `email` IN ('admin', 'support@geeksupportllc.com');

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(120) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_name', COALESCE((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'store_name'), 'GeekRepairPro')),
('phone', '407-246-9887'),
('email', 'support@geekrepairpro.com'),
('address', TRIM(BOTH ', ' FROM CONCAT_WS(', ',
    NULLIF((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'store_address'), ''),
    NULLIF((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'store_city'), ''),
    NULLIF((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'store_country'), ''),
    NULLIF((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'store_zip'), '')
))),
('working_hours', COALESCE((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'support_hours'), 'Mon - Sat: 8:00 AM - 8:00 PM')),
('social_facebook', COALESCE((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'facebook_url'), 'https://facebook.com')),
('social_twitter', COALESCE((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'twitter_url'), 'https://twitter.com')),
('social_linkedin', COALESCE((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'linkedin_url'), 'https://linkedin.com')),
('hero_title', COALESCE((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'homepage_hero_title'), 'Smart Printer Solutions for Home, Office & Business')),
('hero_subtitle', COALESCE((SELECT `setting_value` FROM `settings` WHERE `setting_key` = 'homepage_hero_subtitle'), 'Get genuine printers, professional wireless setup support, instant driver downloads, and premium printer repair guidance.'))
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

CREATE TABLE IF NOT EXISTS `support_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(160) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `printer_brand` varchar(80) NOT NULL DEFAULT '',
  `printer_model` varchar(120) NOT NULL DEFAULT '',
  `issue_type` varchar(160) NOT NULL DEFAULT 'General Support',
  `message` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `support_requests` (`name`, `email`, `phone`, `printer_brand`, `printer_model`, `issue_type`, `message`, `status`, `created_at`)
SELECT
  l.`name`,
  COALESCE(l.`email`, ''),
  COALESCE(l.`phone`, ''),
  '',
  '',
  COALESCE(NULLIF(l.`subject`, ''), 'General Support'),
  l.`message`,
  CASE l.`status`
    WHEN 'closed' THEN 'Resolved'
    WHEN 'contacted' THEN 'In Progress'
    WHEN 'follow_up' THEN 'In Progress'
    ELSE 'New'
  END,
  l.`created_at`
FROM `leads` l
WHERE NOT EXISTS (
  SELECT 1 FROM `support_requests` sr
  WHERE sr.`email` = COALESCE(l.`email`, '')
    AND COALESCE(sr.`message`, '') = COALESCE(l.`message`, '')
    AND sr.`created_at` = l.`created_at`
);

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(160) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `contact_messages` (`name`, `email`, `phone`, `message`, `created_at`)
SELECT l.`name`, COALESCE(l.`email`, ''), COALESCE(l.`phone`, ''), COALESCE(l.`message`, ''), l.`created_at`
FROM `leads` l
WHERE NOT EXISTS (
  SELECT 1 FROM `contact_messages` cm
  WHERE cm.`email` = COALESCE(l.`email`, '')
    AND cm.`message` = COALESCE(l.`message`, '')
    AND cm.`created_at` = l.`created_at`
);

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `role` varchar(100) DEFAULT 'Customer',
  `rating` int(11) DEFAULT 5,
  `feedback` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
