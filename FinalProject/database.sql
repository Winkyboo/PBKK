-- ============================================================================
-- FolkShop (TOKOKU) — Multi-Seller E-Commerce Database Dump (MySQL / MariaDB)
-- Final Project Web Framework (PBKK) — Laravel 12
-- Generated from Laravel Migrations & DatabaseSeeder (12 Domain Tables)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `db_folkshop`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `db_folkshop`;

-- ----------------------------------------------------------------------------
-- 1. Laravel System Tables (migrations, password_reset_tokens, sessions, cache, jobs)
-- ----------------------------------------------------------------------------

DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `vouchers`;
DROP TABLE IF EXISTS `wishlists`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `shipping_addresses`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `stores`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `role` enum('admin','seller','customer') NOT NULL DEFAULT 'customer',
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Domain Tables (11 Relational Tables + users = 12 Domain Tables)
-- ----------------------------------------------------------------------------

CREATE TABLE `stores` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `description` text,
  `city` varchar(80) NOT NULL,
  `address` text,
  `phone` varchar(25) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stores_user_id_unique` (`user_id`),
  UNIQUE KEY `stores_slug_unique` (`slug`),
  KEY `stores_city_index` (`city`),
  KEY `stores_is_verified_index` (`is_verified`),
  KEY `stores_status_index` (`status`),
  CONSTRAINT `stores_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `icon` varchar(60) NOT NULL DEFAULT 'bi-grid',
  `description` text,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `sku` varchar(60) NOT NULL,
  `name` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `original_price` decimal(12,2) DEFAULT NULL,
  `stock` int unsigned NOT NULL DEFAULT '0',
  `weight_grams` int unsigned NOT NULL DEFAULT '250',
  `image` varchar(255) DEFAULT NULL,
  `is_flash_sale` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sold_count` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_price_index` (`price`),
  KEY `products_is_flash_sale_index` (`is_flash_sale`),
  KEY `products_is_active_index` (`is_active`),
  KEY `products_sold_count_index` (`sold_count`),
  KEY `products_store_id_is_active_index` (`store_id`,`is_active`),
  KEY `products_category_id_is_active_index` (`category_id`,`is_active`),
  CONSTRAINT `products_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `shipping_addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `label` varchar(50) NOT NULL DEFAULT 'Rumah',
  `recipient_name` varchar(120) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `address_line` text NOT NULL,
  `city` varchar(80) NOT NULL,
  `province` varchar(80) NOT NULL,
  `postal_code` varchar(15) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipping_addresses_user_id_is_default_index` (`user_id`,`is_default`),
  CONSTRAINT `shipping_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cart_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `is_selected` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_user_id_product_id_unique` (`user_id`,`product_id`),
  CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wishlists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`,`product_id`),
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vouchers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(40) NOT NULL,
  `name` varchar(120) NOT NULL,
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `value` decimal(12,2) NOT NULL,
  `min_purchase` decimal(12,2) NOT NULL DEFAULT '0.00',
  `max_discount` decimal(12,2) DEFAULT NULL,
  `quota` int unsigned NOT NULL DEFAULT '100',
  `used_count` int unsigned NOT NULL DEFAULT '0',
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vouchers_code_unique` (`code`),
  KEY `vouchers_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(40) NOT NULL,
  `checkout_batch` varchar(40) DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `store_id` bigint unsigned NOT NULL,
  `voucher_id` bigint unsigned DEFAULT NULL,
  `shipping_recipient` varchar(120) NOT NULL,
  `shipping_phone` varchar(25) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_city` varchar(80) NOT NULL,
  `shipping_province` varchar(80) DEFAULT NULL,
  `shipping_postal_code` varchar(15) NOT NULL,
  `shipping_method` varchar(80) NOT NULL DEFAULT 'Reguler',
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tracking_number` varchar(80) DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(12,2) NOT NULL,
  `status` enum('pending_payment','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending_payment',
  `customer_note` text,
  `paid_at` timestamp NULL DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_checkout_batch_index` (`checkout_batch`),
  KEY `orders_status_index` (`status`),
  KEY `orders_user_id_status_index` (`user_id`,`status`),
  KEY `orders_store_id_status_index` (`store_id`,`status`),
  KEY `orders_created_at_index` (`created_at`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `orders_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `orders_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_name` varchar(180) NOT NULL,
  `product_price` decimal(12,2) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `quantity` int unsigned NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `payment_code` varchar(40) NOT NULL,
  `method` enum('bank_transfer','qris','ewallet','cod') NOT NULL DEFAULT 'bank_transfer',
  `amount` decimal(12,2) NOT NULL,
  `status` enum('unpaid','waiting_verification','paid','rejected','refunded') NOT NULL DEFAULT 'unpaid',
  `proof_image` varchar(255) DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_order_id_unique` (`order_id`),
  UNIQUE KEY `payments_payment_code_unique` (`payment_code`),
  KEY `payments_status_index` (`status`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reviews_user_id_product_id_order_id_unique` (`user_id`,`product_id`,`order_id`),
  KEY `reviews_product_id_rating_index` (`product_id`,`rating`),
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Seeded Demo Data (Password semua akun demo: password123)
-- ----------------------------------------------------------------------------
-- Data for table `migrations` (12 rows)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
  ('1', '0001_01_01_000000_create_users_table', '1'),
  ('2', '0001_01_01_000001_create_cache_table', '1'),
  ('3', '0001_01_01_000002_create_jobs_table', '1'),
  ('4', '2026_01_01_000001_create_stores_table', '1'),
  ('5', '2026_01_01_000002_create_categories_table', '1'),
  ('6', '2026_01_01_000003_create_products_table', '1'),
  ('7', '2026_01_01_000004_create_shipping_addresses_table', '1'),
  ('8', '2026_01_01_000005_create_cart_items_and_wishlists_table', '1'),
  ('9', '2026_01_01_000006_create_vouchers_table', '1'),
  ('10', '2026_01_01_000007_create_orders_and_order_items_table', '1'),
  ('11', '2026_01_01_000008_create_payments_table', '1'),
  ('12', '2026_01_01_000009_create_reviews_table', '1');

-- Data for table `users` (6 rows)
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `avatar`, `is_active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
  ('1', 'Admin Folkshop', 'admin@folkshop.id', '081100001001', 'admin', NULL, '1', '2026-12-16 11:48:03', '$2y$12$id23yP./PeR4GG4DBeBlKeoZVYG/s5lV0csd6EO4OgY49R17JcrY6', NULL, '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('2', 'Willy Marcelius', 'willy@folkshop.id', '081234560001', 'seller', NULL, '1', '2026-12-16 11:48:03', '$2y$12$id23yP./PeR4GG4DBeBlKeoZVYG/s5lV0csd6EO4OgY49R17JcrY6', NULL, '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('3', 'Nathanael Oliver Amadhika Yuswana', 'nathan@folkshop.id', '081234560002', 'seller', NULL, '1', '2026-12-16 11:48:03', '$2y$12$id23yP./PeR4GG4DBeBlKeoZVYG/s5lV0csd6EO4OgY49R17JcrY6', NULL, '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('4', 'Mario Napitupulu', 'mario@folkshop.id', '081234560003', 'seller', NULL, '1', '2026-12-16 11:48:03', '$2y$12$id23yP./PeR4GG4DBeBlKeoZVYG/s5lV0csd6EO4OgY49R17JcrY6', NULL, '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('5', 'Rennard Filbert Tanjaya', 'rennard@folkshop.id', '081355550001', 'customer', NULL, '1', '2026-12-16 11:48:03', '$2y$12$id23yP./PeR4GG4DBeBlKeoZVYG/s5lV0csd6EO4OgY49R17JcrY6', NULL, '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('6', 'Adriel Mahira Dharma', 'adriel@folkshop.id', '081355550002', 'customer', NULL, '1', '2026-12-16 11:48:03', '$2y$12$id23yP./PeR4GG4DBeBlKeoZVYG/s5lV0csd6EO4OgY49R17JcrY6', NULL, '2026-12-16 11:48:03', '2026-12-16 11:48:03');

-- Data for table `stores` (3 rows)
INSERT INTO `stores` (`id`, `user_id`, `name`, `slug`, `description`, `city`, `address`, `phone`, `logo`, `is_verified`, `status`, `created_at`, `updated_at`) VALUES
  ('1', '2', 'Nusantara Craft & Living', 'nusantara-craft-living', 'Kurasi perlengkapan rumah estetik, kopi specialty Nusantara, dan karya kriya lokal berkualitas tinggi.', 'Surabaya', 'Jl. Dharmahusada Indah No. 48, Gubeng, Surabaya', '031-5948201', NULL, '1', 'active', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('2', '3', 'Karya Tech Official', 'karya-tech-official', 'Toko gadget, periferal kerja produktif, audio nirkabel, dan aksesori teknologi bergaransi resmi.', 'Bandung', 'Jl. Ir. H. Juanda No. 112, Dago, Bandung', '022-2510944', NULL, '1', 'active', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('3', '4', 'Loom & Linen Studio', 'loom-linen-studio', 'Busana harian bernuansa earth-tone, tas kanvas tenun, perawatan diri alami, dan perlengkapan gaya hidup.', 'Yogyakarta', 'Jl. Prawirotaman No. 27, Mergangsan, Yogyakarta', '0274-381290', NULL, '1', 'active', '2026-12-16 11:48:03', '2026-12-16 11:48:03');

-- Data for table `categories` (8 rows)
INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
  ('1', 'Elektronik & Gadget', 'elektronik-gadget', 'bi-laptop', 'Perangkat elektronik, audio, keyboard, dan aksesori kerja modern.', '1', '1', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('2', 'Fashion & Pakaian', 'fashion-pakaian', 'bi-bag-heart', 'Pakaian pria, wanita, dan busana kasual berbahan nyaman.', '1', '2', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('3', 'Rumah & Dekorasi', 'rumah-dekorasi', 'bi-house-heart', 'Dekorasi ruang hangat, lampu meja, keramik, dan perlengkapan rumah.', '1', '3', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('4', 'Kopi & Kuliner', 'kopi-kuliner', 'bi-cup-hot', 'Biji kopi Nusantara, teh artisan, dan camilan rumahan pilihan.', '1', '4', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('5', 'Kesehatan & Kecantikan', 'kesehatan-kecantikan', 'bi-heart-pulse', 'Perawatan kulit alami, aromaterapi, dan kebutuhan harian.', '1', '5', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('6', 'Hobi & Alat Tulis', 'hobi-alat-tulis', 'bi-palette', 'Jurnal kulit, pena kaligrafi, dan perlengkapan kreatif.', '1', '6', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('7', 'Olahraga & Outdoor', 'olahraga-outdoor', 'bi-bicycle', 'Tumbler insulasi, matras yoga, dan perlengkapan aktivitas luar ruang.', '1', '7', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('8', 'Tas & Aksesori', 'tas-aksesori', 'bi-handbag', 'Tas kanvas, ransel laptop, dompet kulit, dan aksesori harian.', '1', '8', '2026-12-16 11:48:03', '2026-12-16 11:48:03');

-- Data for table `products` (16 rows)
INSERT INTO `products` (`id`, `store_id`, `category_id`, `sku`, `name`, `slug`, `short_description`, `description`, `price`, `original_price`, `stock`, `weight_grams`, `image`, `is_flash_sale`, `is_active`, `sold_count`, `created_at`, `updated_at`, `deleted_at`) VALUES
  ('1', '2', '1', 'KT-AUD-001', 'Headphone Wireless ANC Studio Folk S2', 'headphone-wireless-anc-studio-folk-s2', 'Active Noise Cancelling hingga 42dB, baterai 45 jam, bantalan memory foam lembut.', 'Nikmati kejernihan audio kelas studio tanpa gangguan bising sekitar dengan Headphone Wireless ANC Studio Folk S2.\n\nFitur Utama:\n- Active Noise Cancelling (ANC) adaptif hingga 42dB\n- Driver dinamis 40mm dengan bass hangat dan vokal jernih\n- Daya tahan baterai hingga 45 jam (USB-C Fast Charging 10 menit = 5 jam pakai)\n- Bluetooth 5.3 multipoint (tersambung ke laptop & ponsel sekaligus)\n- Garansi resmi Karya Tech 1 tahun.', '489000', '699000', '28', '320', 'uploads/products/headphone-anc.jpg', '1', '1', '142', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('2', '2', '1', 'KT-KBD-002', 'Mechanical Keyboard 75% Hot-Swap Warm Cream', 'mechanical-keyboard-75-hotswap-warm-cream', 'Layout compact 75%, tactile brown switch, tri-mode (Bluetooth/2.4G/USB-C).', 'Keyboard mekanikal compact 75% dengan perpaduan warna keycap Warm Cream & Terracotta yang mempercantik meja kerja Anda.\n\nSpesifikasi:\n- 82 tombol layout 75% + knob volume aluminium\n- Gasket mount dengan busa peredam suara (thocky & halus)\n- Tri-mode connectivity: USB-C, 2.4GHz Wireless, Bluetooth 5.1\n- PCB Hot-swappable 5-pin (kompatibel mayoritas switch)\n- Baterai 4000mAh tahan hingga 3 minggu penggunaan.', '625000', '780000', '14', '860', 'uploads/products/mechanical-keyboard.jpg', '1', '1', '98', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('3', '2', '1', 'KT-PWR-003', 'Charger GaN 65W 3-Port Fast Charging Compact', 'charger-gan-65w-3-port-fast-charging', 'Satu kepala charger untuk laptop, tablet, dan smartphone sekaligus dengan teknologi GaN.', 'Ringkas dan bertenaga, Charger GaN 65W ini mampu mengisi daya MacBook, laptop USB-C, dan smartphone secara bersamaan tanpa cepat panas.\n\nKeunggulan:\n- 2x USB-C PD 3.0 (maks 65W) + 1x USB-A QC 3.0\n- Chip GaN generasi terbaru, 45% lebih kecil dari charger bawaan laptop\n- Proteksi arus berlebih, suhu berlebih, dan korsleting.', '219000', '279000', '45', '160', 'uploads/products/gan-charger.jpg', '0', '1', '210', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('4', '3', '2', 'LL-SHRT-004', 'Kemeja Linen Oversize Terracotta Unisex', 'kemeja-linen-oversize-terracotta-unisex', '100% katun linen bernapas, potongan santai cocok untuk kuliah, kerja, maupun liburan.', 'Dibuat dari bahan Katun Linen alami pilihan yang adem dan jatuh lembut saat dikenakan di iklim tropis Indonesia.\n\nDetail Produk:\n- Material: Cotton Linen Premium 180gsm (tidak menerawang)\n- Potongan relaxed/oversize unisex (tersedia M, L, XL)\n- Kancing batok kelapa natural\n- Jahitan rapi standar butik Yogyakarta.', '185000', '245000', '36', '280', 'uploads/products/linen-shirt.jpg', '1', '1', '176', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('5', '3', '2', 'LL-OUT-005', 'Jaket Chore Canvas Heritage Olive', 'jaket-chore-canvas-heritage-olive', 'Jaket kerja kanvas tebal 12oz dengan 4 saku fungsional bergaya klasik modern.', 'Terinspirasi dari workwear klasik, Jaket Chore Canvas ini dirancang untuk ketahanan jangka panjang sekaligus gaya kasual harian.\n\nDetail:\n- Bahan Kanvas Twill 12oz washed (lembut sejak pemakaian pertama)\n- 3 kantong depan + 1 kantong dalam tersembunyi\n- Warna Olive Earth mudah dipadukan dengan kaus putih atau kemeja.', '329000', NULL, '4', '620', 'uploads/products/chore-jacket.jpg', '0', '1', '64', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('6', '1', '3', 'NC-LMP-006', 'Lampu Meja Keramik Terracotta Warm Glow', 'lampu-meja-keramik-terracotta-warm-glow', 'Kap linen alami + kaki keramik buatan tangan, pencahayaan hangat 2700K untuk ruang santai.', 'Hadirkan suasana ruang kerja dan kamar tidur yang tenang dengan Lampu Meja Keramik buatan pengrajin lokal.\n\nSpesifikasi:\n- Tinggi total 34 cm, diameter kap 20 cm\n- Kaki keramik terracotta bertekstur matte alami\n- Kap kain linen krem + bohlam LED 5W Warm White (termasuk dalam paket)\n- Saklar dimmer putar untuk mengatur intensitas cahaya.', '249000', '335000', '19', '1250', 'uploads/products/ceramic-lamp.jpg', '1', '1', '87', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('7', '1', '3', 'NC-MUG-007', 'Set Cangkir & Teko Keramik Artisan 4 Pcs', 'set-cangkir-teko-keramik-artisan', 'Stoneware glasir krem berbintik alami, aman untuk microwave dan minuman panas.', 'Set penyajian kopi dan teh buatan tangan dengan teknik glasir stoneware khas.\n\nIsi Paket:\n- 1x Teko Keramik 650ml dengan pegangan ergonomis\n- 3x Cangkir 220ml\n- Kemasan kotak kayu pinus & bubble wrap ganda (garansi pecah ganti baru).', '275000', NULL, '22', '1400', 'uploads/products/ceramic-tea-set.jpg', '0', '1', '53', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('8', '1', '4', 'NC-COF-008', 'Kopi Arabika Gayo Honey Process 250g', 'kopi-arabika-gayo-honey-process-250g', 'Single origin Aceh Gayo, notes gula aren, jeruk manis, dan cokelat lembut. Fresh roast!', 'Disangrai dalam batch kecil setiap pekan untuk menjaga kesegaran aroma kopi Nusantara terbaik.\n\nProfil Rasa:\n- Origin: Takengon, Aceh Gayo (1.500 mdpl)\n- Proses: Red Honey\n- Tasting Notes: Brown Sugar, Sweet Orange, Milk Chocolate\n- Profil Sangrai: Medium (cocok untuk V60, Aeropress, maupun Espresso)\n- Tersedia bentuk biji utuh (whole bean) atau giling medium.', '88000', '115000', '60', '280', 'uploads/products/gayo-coffee.jpg', '1', '1', '312', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('9', '1', '4', 'NC-TEA-009', 'Teh Artisan Melati & Chamomile Kaleng 80g', 'teh-artisan-melati-chamomile-80g', 'Daun teh hijau pilihan dipadu bunga melati dan chamomile utuh untuk relaksasi sore.', 'Racikan teh daun utuh (loose leaf) tanpa perisa buatan yang menghadirkan keharuman bunga melati dan ketenangan chamomile.\n\nSaran Penyeduhan:\n- 1 sendok teh untuk 250ml air bersuhu 85°C, seduh 3 menit.\n- Bisa diseduh ulang hingga 2–3 kali.', '69000', NULL, '42', '150', 'uploads/products/artisan-tea.jpg', '0', '1', '124', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('10', '3', '5', 'LL-SKN-010', 'Serum Wajah Niacinamide 5% + Centella 30ml', 'serum-niacinamide-centella-30ml', 'Mencerahkan kulit kusam, menenangkan kemerahan, formula ringan bebas alkohol & parfum.', 'Diformulasikan untuk kulit tropis yang sering terpapar matahari dan polusi. Membantu meratakan warna kulit dan menjaga skin barrier.\n\nKandungan Utama:\n- Niacinamide 5% grade dermatologis\n- Ekstrak Centella Asiatica & Panthenol\n- Sudah terdaftar BPOM & dermatologically tested.', '112000', '145000', '54', '120', 'uploads/products/botanical-serum.jpg', '1', '1', '238', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('11', '1', '5', 'NC-CND-011', 'Lilin Aromaterapi Soy Wax Sandalwood & Vanilla', 'lilin-aromaterapi-sandalwood-vanilla', '100% soy wax alami dengan sumbu kayu yang berderak lembut, waktu bakar 40 jam.', 'Lilin aromaterapi berbahan dasar lilin kedelai ramah lingkungan dengan paduan aroma kayu cendana hangat dan vanila lembut.\n\nDetail:\n- Berat bersih 180g dalam gelas amber elegan\n- Sumbu kayu alami menghasilkan suara crackling menenangkan\n- Bebas parafin & ftalat.', '95000', NULL, '31', '340', 'uploads/products/soy-candle.jpg', '0', '1', '91', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('12', '1', '6', 'NC-JRN-012', 'Buku Jurnal Kulit A5 Dotted 120gsm Refillable', 'buku-jurnal-kulit-a5-dotted-120gsm', 'Kertas ivory tebal anti tembus tinta, sampul kulit sintetis premium warna cognac.', 'Teman mencatat ide, sketsa, maupun bullet journal harian Anda.\n\nSpesifikasi:\n- Ukuran A5 (14.8 x 21 cm), 192 halaman dotted 5mm\n- Kertas cream 120gsm aman untuk fountain pen & brush pen\n- Dilengkapi pita pembatas, karet pengikat, dan kantong belakang.', '128000', '159000', '3', '410', 'uploads/products/leather-journal.jpg', '0', '1', '115', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('13', '2', '7', 'KT-TMB-013', 'Tumbler Vacuum Stainless 750ml Terracotta Matte', 'tumbler-vacuum-stainless-750ml-terracotta', 'Tahan dingin 24 jam & panas 12 jam, lapisan powder-coat anti slip, bebas BPA.', 'Botol minum insulasi dinding ganda berbahan Stainless Steel SUS 304 food-grade.\n\nKeunggulan:\n- Kapasitas lega 750ml dengan mulut lebar mudah dibersihkan\n- Tutup anti bocor dilengkapi pegangan lipat\n- Tidak berembun di luar saat diisi air es.', '149000', '199000', '48', '380', 'uploads/products/vacuum-tumbler.jpg', '1', '1', '264', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('14', '3', '7', 'LL-YOG-014', 'Matras Yoga Anti-Slip TPE 6mm + Tali Strap', 'matras-yoga-anti-slip-tpe-6mm', 'Bantalan empuk ramah lutut, tekstur anti-selip dua sisi, ringan dibawa ke studio.', 'Matras olahraga serbaguna berbahan TPE ramah lingkungan tanpa bau menyengat.\n\nSpesifikasi:\n- Ukuran 183 x 61 cm, ketebalan 6mm\n- Garis panduan alignment tubuh tercetak halus\n- Gratis tali strap pengikat untuk dibawa bepergian.', '179000', NULL, '25', '950', 'uploads/products/yoga-mat.jpg', '0', '1', '79', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('15', '3', '8', 'LL-BAG-015', 'Ransel Laptop Kanvas Anti-Air 15.6 Inch Sand', 'ransel-laptop-kanvas-anti-air-15-inch', 'Kompartemen laptop empuk hingga 15.6 inch, kanvas water-repellent, aksen kulit vegtan.', 'Tas punggung harian untuk mahasiswa dan pekerja kreatif dengan estetika hangat dan fungsionalitas tinggi.\n\nFitur:\n- Muat laptop 15.6 inch dengan busa pelindung 360°\n- 2 saku botol samping + saku akses cepat di depan\n- Tali bahu ergonomis empuk & strap koper di bagian belakang.', '295000', '385000', '21', '740', 'uploads/products/canvas-backpack.jpg', '1', '1', '189', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL),
  ('16', '3', '8', 'LL-TOT-016', 'Tote Bag Kanvas Tenun Nusantara Everyday', 'tote-bag-kanvas-tenun-nusantara', 'Kanvas tebal 14oz dengan ritsleting penuh, saku dalam, dan sentuhan motif tenun.', 'Tote bag luas yang sanggup menampung laptop 14 inch, buku catatan, tumbler, dan kebutuhan harian Anda dengan rapi.\n\nDetail:\n- Dimensi 38 x 34 x 11 cm\n- Penutup ritsleting YKK + saku kecil beritsleting di dalam\n- Lapisan furing katun halus.', '135000', NULL, '39', '350', 'uploads/products/woven-tote.jpg', '0', '1', '147', '2026-12-16 11:48:03', '2026-12-16 11:48:03', NULL);

-- Data for table `vouchers` (3 rows)
INSERT INTO `vouchers` (`id`, `code`, `name`, `type`, `value`, `min_purchase`, `max_discount`, `quota`, `used_count`, `starts_at`, `expires_at`, `is_active`, `created_at`, `updated_at`) VALUES
  ('1', 'FOLK10', 'Diskon 10% Belanja FolkShop', 'percentage', '10', '100000', '50000', '200', '14', '2026-12-06 11:48:03', '2027-03-16 11:48:03', '1', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('2', 'HEMAT25K', 'Potongan Langsung Rp 25.000', 'fixed', '25000', '150000', NULL, '150', '9', '2026-12-06 11:48:03', '2027-03-16 11:48:03', '1', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('3', 'WELCOME15', 'Promo Pengguna Baru 15%', 'percentage', '15', '75000', '40000', '100', '5', '2026-12-11 11:48:03', '2027-02-16 11:48:03', '1', '2026-12-16 11:48:03', '2026-12-16 11:48:03');

-- Data for table `shipping_addresses` (3 rows)
INSERT INTO `shipping_addresses` (`id`, `user_id`, `label`, `recipient_name`, `phone`, `address_line`, `city`, `province`, `postal_code`, `is_default`, `created_at`, `updated_at`) VALUES
  ('1', '5', 'Kos ITS Keputih', 'Rennard Filbert Tanjaya', '081355550001', 'Jl. Teknik Kimia No. 14, Keputih, Sukolilo', 'Surabaya', 'Jawa Timur', '60111', '1', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('2', '5', 'Rumah Orang Tua', 'Rennard Filbert Tanjaya', '081355550001', 'Perumahan Graha Famili Blok C-12, Wiyung', 'Surabaya', 'Jawa Timur', '60227', '0', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('3', '6', 'Kantor', 'Adriel Mahira Dharma', '081355550002', 'Jl. Asia Afrika No. 88, Lantai 4', 'Bandung', 'Jawa Barat', '40112', '1', '2026-12-16 11:48:03', '2026-12-16 11:48:03');

-- Data for table `orders` (8 rows)
INSERT INTO `orders` (`id`, `order_code`, `checkout_batch`, `user_id`, `store_id`, `voucher_id`, `shipping_recipient`, `shipping_phone`, `shipping_address`, `shipping_city`, `shipping_province`, `shipping_postal_code`, `shipping_method`, `shipping_cost`, `tracking_number`, `subtotal`, `discount_amount`, `total_amount`, `status`, `customer_note`, `paid_at`, `shipped_at`, `completed_at`, `cancelled_at`, `cancel_reason`, `created_at`, `updated_at`) VALUES
  ('1', 'FS-20261207-A101', 'BCH-SEED-A101', '5', '2', '1', 'Rennard Filbert Tanjaya', '081355550001', 'Jl. Teknik Kimia No. 14, Keputih, Sukolilo', 'Surabaya', 'Jawa Timur', '60111', 'Reguler (J&T / JNE · 2–3 hari)', '15000', 'JNT-8820194812', '489000', '48900', '455100', 'completed', NULL, '2026-12-10 10:42:00', '2026-12-10 18:30:00', '2026-12-12 10:30:00', NULL, NULL, '2026-12-10 10:30:00', '2026-12-10 10:30:00'),
  ('2', 'FS-20261208-B202', 'BCH-SEED-B202', '6', '1', NULL, 'Adriel Mahira Dharma', '081355550002', 'Jl. Asia Afrika No. 88, Lantai 4', 'Bandung', 'Jawa Barat', '40112', 'Reguler (J&T / JNE · 2–3 hari)', '15000', 'SCP-7710293841', '425000', '0', '440000', 'completed', NULL, '2026-12-11 10:42:00', '2026-12-11 18:30:00', '2026-12-13 10:30:00', NULL, NULL, '2026-12-11 10:30:00', '2026-12-11 10:30:00'),
  ('3', 'FS-20261209-C303', 'BCH-SEED-C303', '5', '3', '2', 'Rennard Filbert Tanjaya', '081355550001', 'Jl. Teknik Kimia No. 14, Keputih, Sukolilo', 'Surabaya', 'Jawa Timur', '60111', 'Express Next Day (1 hari)', '28000', 'JNE-YES-9901283', '480000', '25000', '483000', 'completed', NULL, '2026-12-12 10:42:00', '2026-12-12 18:30:00', '2026-12-14 10:30:00', NULL, NULL, '2026-12-12 10:30:00', '2026-12-12 10:30:00'),
  ('4', 'FS-20261210-D404', 'BCH-SEED-D404', '6', '2', NULL, 'Adriel Mahira Dharma', '081355550002', 'Jl. Asia Afrika No. 88, Lantai 4', 'Bandung', 'Jawa Barat', '40112', 'Reguler (J&T / JNE · 2–3 hari)', '15000', 'JNT-4481920112', '774000', '0', '789000', 'completed', NULL, '2026-12-13 10:42:00', '2026-12-13 18:30:00', '2026-12-15 10:30:00', NULL, NULL, '2026-12-13 10:30:00', '2026-12-13 10:30:00'),
  ('5', 'FS-20261211-E505', 'BCH-SEED-E505', '5', '3', NULL, 'Rennard Filbert Tanjaya', '081355550001', 'Jl. Teknik Kimia No. 14, Keputih, Sukolilo', 'Surabaya', 'Jawa Timur', '60111', 'Reguler (J&T / JNE · 2–3 hari)', '15000', 'SCP-6620194420', '359000', '0', '374000', 'shipped', NULL, '2026-12-14 10:42:00', '2026-12-14 18:30:00', NULL, NULL, NULL, '2026-12-14 10:30:00', '2026-12-14 10:30:00'),
  ('6', 'FS-20261212-F606', 'BCH-SEED-F606', '5', '1', NULL, 'Rennard Filbert Tanjaya', '081355550001', 'Jl. Teknik Kimia No. 14, Keputih, Sukolilo', 'Surabaya', 'Jawa Timur', '60111', 'Reguler (J&T / JNE · 2–3 hari)', '15000', NULL, '344000', '0', '359000', 'processing', NULL, '2026-12-15 10:42:00', NULL, NULL, NULL, NULL, '2026-12-15 10:30:00', '2026-12-15 10:30:00'),
  ('7', 'FS-20261213-G707', 'BCH-SEED-G707', '6', '2', '3', 'Adriel Mahira Dharma', '081355550002', 'Jl. Asia Afrika No. 88, Lantai 4', 'Bandung', 'Jawa Barat', '40112', 'Hemat (SiCepat Halu · 3–5 hari)', '10000', NULL, '219000', '32850', '196150', 'pending_payment', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-16 10:30:00', '2026-12-16 10:30:00'),
  ('8', 'FS-20261213-H808', 'BCH-SEED-H808', '5', '1', NULL, 'Rennard Filbert Tanjaya', '081355550001', 'Jl. Teknik Kimia No. 14, Keputih, Sukolilo', 'Surabaya', 'Jawa Timur', '60111', 'Reguler (J&T / JNE · 2–3 hari)', '15000', NULL, '223000', '0', '238000', 'pending_payment', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-16 10:30:00', '2026-12-16 10:30:00');

-- Data for table `order_items` (14 rows)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_price`, `product_image`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
  ('1', '1', '1', 'Headphone Wireless ANC Studio Folk S2', '489000', 'uploads/products/headphone-anc.jpg', '1', '489000', '2026-12-10 10:30:00', '2026-12-10 10:30:00'),
  ('2', '2', '8', 'Kopi Arabika Gayo Honey Process 250g', '88000', 'uploads/products/gayo-coffee.jpg', '2', '176000', '2026-12-11 10:30:00', '2026-12-11 10:30:00'),
  ('3', '2', '6', 'Lampu Meja Keramik Terracotta Warm Glow', '249000', 'uploads/products/ceramic-lamp.jpg', '1', '249000', '2026-12-11 10:30:00', '2026-12-11 10:30:00'),
  ('4', '3', '4', 'Kemeja Linen Oversize Terracotta Unisex', '185000', 'uploads/products/linen-shirt.jpg', '1', '185000', '2026-12-12 10:30:00', '2026-12-12 10:30:00'),
  ('5', '3', '15', 'Ransel Laptop Kanvas Anti-Air 15.6 Inch Sand', '295000', 'uploads/products/canvas-backpack.jpg', '1', '295000', '2026-12-12 10:30:00', '2026-12-12 10:30:00'),
  ('6', '4', '2', 'Mechanical Keyboard 75% Hot-Swap Warm Cream', '625000', 'uploads/products/mechanical-keyboard.jpg', '1', '625000', '2026-12-13 10:30:00', '2026-12-13 10:30:00'),
  ('7', '4', '13', 'Tumbler Vacuum Stainless 750ml Terracotta Matte', '149000', 'uploads/products/vacuum-tumbler.jpg', '1', '149000', '2026-12-13 10:30:00', '2026-12-13 10:30:00'),
  ('8', '5', '10', 'Serum Wajah Niacinamide 5% + Centella 30ml', '112000', 'uploads/products/botanical-serum.jpg', '2', '224000', '2026-12-14 10:30:00', '2026-12-14 10:30:00'),
  ('9', '5', '16', 'Tote Bag Kanvas Tenun Nusantara Everyday', '135000', 'uploads/products/woven-tote.jpg', '1', '135000', '2026-12-14 10:30:00', '2026-12-14 10:30:00'),
  ('10', '6', '7', 'Set Cangkir & Teko Keramik Artisan 4 Pcs', '275000', 'uploads/products/ceramic-tea-set.jpg', '1', '275000', '2026-12-15 10:30:00', '2026-12-15 10:30:00'),
  ('11', '6', '9', 'Teh Artisan Melati & Chamomile Kaleng 80g', '69000', 'uploads/products/artisan-tea.jpg', '1', '69000', '2026-12-15 10:30:00', '2026-12-15 10:30:00'),
  ('12', '7', '3', 'Charger GaN 65W 3-Port Fast Charging Compact', '219000', 'uploads/products/gan-charger.jpg', '1', '219000', '2026-12-16 10:30:00', '2026-12-16 10:30:00'),
  ('13', '8', '11', 'Lilin Aromaterapi Soy Wax Sandalwood & Vanilla', '95000', 'uploads/products/soy-candle.jpg', '1', '95000', '2026-12-16 10:30:00', '2026-12-16 10:30:00'),
  ('14', '8', '12', 'Buku Jurnal Kulit A5 Dotted 120gsm Refillable', '128000', 'uploads/products/leather-journal.jpg', '1', '128000', '2026-12-16 10:30:00', '2026-12-16 10:30:00');

-- Data for table `payments` (8 rows)
INSERT INTO `payments` (`id`, `order_id`, `payment_code`, `method`, `amount`, `status`, `proof_image`, `verified_by`, `verified_at`, `notes`, `created_at`, `updated_at`) VALUES
  ('1', '1', 'PAY-20261207-A101', 'qris', '455100', 'paid', NULL, '1', '2026-12-10 10:42:00', 'Pembayaran terverifikasi.', '2026-12-10 10:30:00', '2026-12-10 10:30:00'),
  ('2', '2', 'PAY-20261208-B202', 'bank_transfer', '440000', 'paid', NULL, '1', '2026-12-11 10:42:00', 'Pembayaran terverifikasi.', '2026-12-11 10:30:00', '2026-12-11 10:30:00'),
  ('3', '3', 'PAY-20261209-C303', 'ewallet', '483000', 'paid', NULL, '1', '2026-12-12 10:42:00', 'Pembayaran terverifikasi.', '2026-12-12 10:30:00', '2026-12-12 10:30:00'),
  ('4', '4', 'PAY-20261210-D404', 'qris', '789000', 'paid', NULL, '1', '2026-12-13 10:42:00', 'Pembayaran terverifikasi.', '2026-12-13 10:30:00', '2026-12-13 10:30:00'),
  ('5', '5', 'PAY-20261211-E505', 'ewallet', '374000', 'paid', NULL, '1', '2026-12-14 10:42:00', 'Pembayaran terverifikasi.', '2026-12-14 10:30:00', '2026-12-14 10:30:00'),
  ('6', '6', 'PAY-20261212-F606', 'qris', '359000', 'paid', NULL, '1', '2026-12-15 10:42:00', 'Pembayaran terverifikasi.', '2026-12-15 10:30:00', '2026-12-15 10:30:00'),
  ('7', '7', 'PAY-20261213-G707', 'bank_transfer', '196150', 'waiting_verification', 'uploads/payments/sample-transfer-proof.svg', NULL, NULL, 'Menunggu verifikasi bukti transfer oleh Admin.', '2026-12-16 10:30:00', '2026-12-16 10:30:00'),
  ('8', '8', 'PAY-20261213-H808', 'bank_transfer', '238000', 'unpaid', NULL, NULL, NULL, NULL, '2026-12-16 10:30:00', '2026-12-16 10:30:00');

-- Data for table `reviews` (7 rows)
INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `order_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
  ('1', '5', '1', '1', '5', 'ANC-nya benar-benar meredam suara bising kos! Bantalan empuk banget dipakai kerja lama dan pengiriman cepat.', '2026-12-12 10:30:00', '2026-12-12 10:30:00'),
  ('2', '6', '8', '2', '5', 'Aroma gula arennya wangi banget saat diseduh V60. Pasti repeat order!', '2026-12-13 10:30:00', '2026-12-13 10:30:00'),
  ('3', '6', '6', '2', '5', 'Packing kayu super aman, warna keramik terracotta-nya bikin kamar langsung hangat dan estetik.', '2026-12-13 10:30:00', '2026-12-13 10:30:00'),
  ('4', '5', '4', '3', '5', 'Bahan linennya adem banget tidak gerah, jahitan rapi dan warna persis foto.', '2026-12-14 10:30:00', '2026-12-14 10:30:00'),
  ('5', '5', '15', '3', '4', 'Muat laptop 15 inch plus charger dan buku kuliah, kompartemen empuk.', '2026-12-14 10:30:00', '2026-12-14 10:30:00'),
  ('6', '6', '2', '4', '5', 'Suara switch-nya empuk dan thocky, pairing Bluetooth ke Mac dan Windows lancar jaya.', '2026-12-15 10:30:00', '2026-12-15 10:30:00'),
  ('7', '6', '13', '4', '5', 'Es batu beneran awet dari pagi sampai malam, warna matte-nya cakep!', '2026-12-15 10:30:00', '2026-12-15 10:30:00');

-- Data for table `cart_items` (2 rows)
INSERT INTO `cart_items` (`id`, `user_id`, `product_id`, `quantity`, `is_selected`, `created_at`, `updated_at`) VALUES
  ('1', '5', '8', '2', '1', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('2', '5', '13', '1', '1', '2026-12-16 11:48:03', '2026-12-16 11:48:03');

-- Data for table `wishlists` (2 rows)
INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
  ('1', '5', '6', '2026-12-16 11:48:03', '2026-12-16 11:48:03'),
  ('2', '5', '2', '2026-12-16 11:48:03', '2026-12-16 11:48:03');

SET FOREIGN_KEY_CHECKS = 1;
