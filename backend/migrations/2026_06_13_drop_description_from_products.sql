USE `geekrepairpro`;

-- This project uses products.description on the frontend, admin product forms,
-- and CSV import/export. Keep the column present even if an older migration
-- attempted to remove it.
ALTER TABLE `products`
  ADD COLUMN IF NOT EXISTS `description` text DEFAULT NULL AFTER `rating`;
