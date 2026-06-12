-- GeekRepairPro Database Schema and Seed Data
CREATE DATABASE IF NOT EXISTS `geekrepairpro` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `geekrepairpro`;

-- 1. Admins Table
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admin Credential (email: support@geekrepairpro.com, password: 4072469887!@#$%)
INSERT INTO `admins` (`email`, `password`, `name`) VALUES 
('support@geekrepairpro.com', '$2y$10$W6K.jcmF3KWj54YxqgTu.OKGyEwzOZm8u5seoM.wrfEmDiy4q19N2', 'GeekRepairPro Admin');

-- 2. Categories Table
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Home Printers', 'home-printers', 'Versatile, easy-to-use printers perfect for home documents, school projects, and photos.'),
(2, 'Office Printers', 'office-printers', 'High-speed, heavy-duty printers designed for busy workgroups and office environments.'),
(3, 'Inkjet Printers', 'inkjet-printers', 'Printers that use liquid ink to produce high-quality, vivid color documents and photos.'),
(4, 'Laser Printers', 'laser-printers', 'Fast, efficient printers that use toner cartridges for crisp text and high-volume black & white printing.'),
(5, 'Scanners', 'scanners', 'Professional flatbed and sheet-fed scanning systems for high-resolution document digitization.'),
(6, 'Accessories', 'accessories', 'Ink cartridges, toner, photo paper, printer cables, and other replacement components.');

-- 3. Products Table
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `brand` VARCHAR(100) NOT NULL,
  `category_id` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `old_price` DECIMAL(10,2) DEFAULT NULL,
  `rating` DECIMAL(2,1) DEFAULT 5.0,
  `image_url` VARCHAR(255) DEFAULT NULL,
  `short_description` TEXT,
  `description` TEXT,
  `specifications` TEXT, -- JSON format string
  `is_featured` TINYINT DEFAULT 0,
  `is_sale` TINYINT DEFAULT 0,
  `is_out_of_stock` TINYINT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Products
INSERT INTO `products` (`id`, `name`, `slug`, `brand`, `category_id`, `price`, `old_price`, `rating`, `image_url`, `short_description`, `description`, `specifications`, `is_featured`, `is_sale`, `is_out_of_stock`) VALUES
(1, 'EcoTank Pro ET-5850 Supertank Printer', 'ecotank-pro-et-5850-supertank-printer', 'Epson', 2, 849.99, 899.99, 4.8, 'epson-et5850.png', 'Heavy-duty cartridge-free printing for business offices. Includes dynamic duplex printing, scanning, and high capacity paper trays.', 'The EcoTank Pro ET-5850 wireless all-in-one offers fast Cartridge-Free Printing with easy-to-fill supersized ink tanks. You can save up to 80 percent on ink with low-cost replacement bottles. Featuring high-speed print rates and auto two-sided scanning, it is perfect for demanding office environments.', '{"Print Speed":"25 ppm (Black/Color)","Functions":"Print, Copy, Scan, Fax","Connectivity":"USB, Ethernet, Wi-Fi","Paper Capacity":"500 sheets","Resolution":"4800 x 1200 dpi"}', 1, 1, 0),
(2, 'LaserJet Pro MFP M428fdw Wireless Mono', 'laserjet-pro-mfp-m428fdw-wireless-mono', 'HP', 4, 429.00, 479.99, 4.7, 'hp-m428fdw.png', 'Reliable monochrome laser printer with robust scanning and advanced security features built for business efficiency.', 'The HP LaserJet Pro MFP M428fdw is designed to let you focus your time where it is most effective-growing your business and staying ahead of the competition. It features exceptional print speed, wireless capabilities, and dual-band Wi-Fi connection, along with HP Wolf Pro Security.', '{"Print Speed":"40 ppm (Black)","Functions":"Print, Copy, Scan, Fax","Connectivity":"USB, Ethernet, Wi-Fi","Paper Capacity":"350 sheets","Resolution":"1200 x 1200 dpi"}', 1, 0, 0),
(3, 'PIXMA TR8620a All-in-One Inkjet Printer', 'pixma-tr8620a-all-in-one-inkjet-printer', 'Canon', 1, 179.99, 199.99, 4.5, 'canon-tr8620a.png', 'Perfect home office printer featuring a 4.3\" LCD touchscreen, auto document feeder, and photo printing.', 'When you need a home office printer that can handle all your work needs from photos, reports, and contracts to tickets and family files, the PIXMA TR8620a has you covered. It includes 5 individual inks, duplex printing, and mobile support.', '{"Print Speed":"15 ipm (Black), 10 ipm (Color)","Functions":"Print, Copy, Scan, Fax","Connectivity":"USB, Wi-Fi, Bluetooth","Paper Capacity":"100 sheets","Resolution":"4800 x 1200 dpi"}', 0, 1, 0),
(4, 'MFC-L2750DW Compact Monochrome Laser All-in-One', 'mfc-l2750dw-compact-monochrome-laser-all-in-one', 'Brother', 4, 249.99, NULL, 4.6, 'brother-l2750dw.png', 'Compact monochrome laser all-in-one with print, copy, scan, and fax capabilities, featuring NFC and wireless connectivity.', 'The Brother MFC-L2750DW is a reliable choice for the busy home or small office. It features print speeds of up to 36 pages per minute, single-pass duplex copying and scanning, and cloud connectivity through a 2.7-inch color touchscreen.', '{"Print Speed":"36 ppm (Black)","Functions":"Print, Copy, Scan, Fax","Connectivity":"USB, Ethernet, Wi-Fi, NFC","Paper Capacity":"250 sheets","Resolution":"2400 x 600 dpi"}', 1, 0, 0),
(5, 'ImageFORMULA DR-C225 II Document Scanner', 'imageformula-dr-c225-ii-document-scanner', 'Canon', 5, 299.00, 329.00, 4.4, 'canon-c225.png', 'Sleek, space-saving desktop scanner designed for high-resolution, quick duplex document capture.', 'The Canon imageFORMULA DR-C225 II document scanner features a unique vertical layout that saves workspace. Perfect for general office scanning, small business registers, and digital archiving.', '{"Scan Speed":"25 ppm / 50 ipm","Functions":"Color/Grayscale Duplex Scan","Connectivity":"USB 2.0","Paper Capacity":"30 sheets ADF","Resolution":"600 dpi"}', 0, 0, 0),
(6, 'Genuine High Capacity Black Ink Bottle', 'genuine-high-capacity-black-ink-bottle', 'Epson', 6, 24.99, 29.99, 4.9, 'epson-black-ink.png', 'Genuine replacement black ink bottle designed to deliver long-lasting, smudge-resistant printing output.', 'High capacity black ink bottle compatible with EcoTank series. Yields up to 6,000 pages of sharp, clean prints with high efficiency.', '{"Yield":"6,000 pages","Ink Type":"Pigment Black","Volume":"127 ml","Compatibility":"EcoTank ET-5800/ET-5850"}', 0, 1, 0);

-- 4. Orders Table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_number` VARCHAR(50) NOT NULL UNIQUE,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_email` VARCHAR(100) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `address` TEXT NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `state` VARCHAR(100) NOT NULL,
  `zip_code` VARCHAR(20) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `payment_status` VARCHAR(20) DEFAULT 'Pending',
  `order_status` VARCHAR(20) DEFAULT 'Pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Sample Order
INSERT INTO `orders` (`id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `address`, `city`, `state`, `zip_code`, `total_amount`, `payment_status`, `order_status`, `created_at`) VALUES
(1, 'ORD-2026-61122', 'John Doe', 'johndoe@example.com', '+1 555-0199', '123 Tech Lane, Suite A', 'San Francisco', 'CA', '94105', 1054.97, 'Paid', 'Processing', '2026-06-11 10:00:00');

-- 5. Order Items Table
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `quantity` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Sample Order Items
INSERT INTO `order_items` (`order_id`, `product_id`, `price`, `quantity`) VALUES
(1, 1, 849.99, 1),
(1, 3, 179.99, 1),
(1, 6, 24.99, 1);

-- 6. Support Requests Table
CREATE TABLE IF NOT EXISTS `support_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `printer_brand` VARCHAR(50) NOT NULL,
  `printer_model` VARCHAR(100) NOT NULL,
  `issue_type` VARCHAR(100) NOT NULL,
  `message` TEXT,
  `status` VARCHAR(20) DEFAULT 'New',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Support Requests
INSERT INTO `support_requests` (`id`, `name`, `email`, `phone`, `printer_brand`, `printer_model`, `issue_type`, `message`, `status`) VALUES
(1, 'Alice Smith', 'alice@example.com', '1234567890', 'HP', 'LaserJet M428fdw', 'Wireless Setup', 'Unable to connect my printer to the local Wi-Fi router. The device is failing to obtain an IP address.', 'New'),
(2, 'Robert Johnson', 'robert@example.com', '9876543210', 'Canon', 'PIXMA TR8620a', 'Printer Offline Fix', 'The printer frequently goes offline on my macOS laptop. I have to restart the printer every time I want to print.', 'In Progress');

-- 7. Contact Messages Table
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Contact Message
INSERT INTO `contact_messages` (`name`, `email`, `phone`, `message`) VALUES
('Michael Green', 'michael@example.com', '+1 555-0182', 'Interested in bulk ordering 10 Epson ET-5850 printers for our accounting firm. Do you offer corporate pricing?');

-- 8. Testimonials Table
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `role` VARCHAR(100) DEFAULT 'Customer',
  `rating` INT DEFAULT 5,
  `feedback` TEXT NOT NULL,
  `image_url` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Testimonials
INSERT INTO `testimonials` (`name`, `role`, `rating`, `feedback`, `image_url`) VALUES
('Sarah Jenkins', 'Small Business Owner', 5, 'The printer setup assistance was a lifesaver. I bought an office printer, and GeekRepairPro walked me through wireless configuration step-by-step. Extremely professional service!', 't1.jpg'),
('David Vance', 'Home User', 5, 'Fast delivery, authentic products, and the driver setup guides on their website got my Canon printer up and running in under 5 minutes. Best support team ever.', 't2.jpg'),
('Emily Rogers', 'Office Administrator', 5, 'We order all of our laser printers and scanners here. When a paper jam issue crippled our scanner, their offline fixes and chat support resolved the problem instantly.', 't3.jpg');

-- 9. Site Settings Table
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` TEXT,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Site Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'GeekRepairPro'),
('phone', '407-246-9887'),
('email', 'support@geekrepairpro.com'),
('address', '4307 Vineland Road, Suite H-12, Orlando, FL 32811'),
('working_hours', 'Mon - Sat: 8:00 AM - 8:00 PM'),
('social_facebook', 'https://facebook.com/geekrepairpro'),
('social_twitter', 'https://twitter.com/geekrepairpro'),
('social_linkedin', 'https://linkedin.com/company/geekrepairpro'),
('hero_title', 'Smart Printer Solutions for Home, Office & Business'),
('hero_subtitle', 'Get genuine printers, professional wireless setup support, instant driver downloads, and premium printer repair guidance from certified technicians.');
