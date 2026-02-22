-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           8.0.30 - MySQL Community Server - GPL
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.15.0.7171
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Copiando dados para a tabela db_ecommerce.brands: ~3 rows (aproximadamente)
INSERT INTO `brands` (`brand_id`, `brand_name`, `brand_image`, `brand_slug`, `created_at`, `updated_at`) VALUES
	(1, 'Apple', 'apple.png', 'apple', NULL, NULL),
	(2, 'Samsung', 'samsung.png', 'samsung', NULL, NULL),
	(3, 'Nike', 'nike.png', 'nike', NULL, NULL);

-- Copiando dados para a tabela db_ecommerce.categories: ~3 rows (aproximadamente)
INSERT INTO `categories` (`category_id`, `category_name`, `category_image`, `category_slug`, `created_at`, `updated_at`) VALUES
	(1, 'Eletrônicos', 'eletronicos.jpg', 'eletronicos', NULL, NULL),
	(2, 'Moda', 'moda.jpg', 'moda', NULL, NULL),
	(3, 'Casa e Decoração', 'casa.jpg', 'casa-decoracao', NULL, NULL);

-- Copiando dados para a tabela db_ecommerce.coupons: ~2 rows (aproximadamente)
INSERT INTO `coupons` (`coupon_id`, `coupon_code`, `discount_amount`, `expiration_date`, `coupon_status`, `vendor_id`, `created_at`, `updated_at`) VALUES
	(1, 'TECH10', 10, '2026-03-24 01:48:26', 1, 1, NULL, NULL),
	(2, 'FASHION20', 20, '2026-03-09 01:48:26', 1, 2, NULL, NULL);

-- Copiando dados para a tabela db_ecommerce.failed_jobs: ~0 rows (aproximadamente)

-- Copiando dados para a tabela db_ecommerce.migrations: ~0 rows (aproximadamente)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_resets_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2023_05_31_194504_notifications', 1),
	(6, '2023_06_17_182128_add_social_login', 1),
	(7, '2026_02_21_221253_create_categories_table', 1),
	(8, '2026_02_21_221255_create_brands_table', 1),
	(9, '2026_02_21_221257_create_sub_categories_table', 1),
	(10, '2026_02_21_221259_create_vendor_shops_table', 1),
	(11, '2026_02_21_221301_create_products_table', 1),
	(12, '2026_02_21_221303_create_product_images_table', 1),
	(13, '2026_02_21_221305_create_product_offers_table', 1),
	(14, '2026_02_21_221306_create_coupons_table', 1);

-- Copiando dados para a tabela db_ecommerce.notifications: ~0 rows (aproximadamente)

-- Copiando dados para a tabela db_ecommerce.password_resets: ~0 rows (aproximadamente)

-- Copiando dados para a tabela db_ecommerce.personal_access_tokens: ~0 rows (aproximadamente)

-- Copiando dados para a tabela db_ecommerce.product_images: ~3 rows (aproximadamente)
INSERT INTO `product_images` (`image_id`, `product_image`, `image_product_id`, `created_at`, `updated_at`) VALUES
	(1, 'iphone_angle_1.jpg', 1, NULL, NULL),
	(2, 'iphone_angle_2.jpg', 1, NULL, NULL),
	(3, 'nike_sole_view.jpg', 2, NULL, NULL);

-- Copiando dados para a tabela db_ecommerce.product_offers: ~2 rows (aproximadamente)
INSERT INTO `product_offers` (`offer_id`, `hot_deal`, `featured_product`, `special_offer`, `special_deal`, `offer_product_id`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 0, 1, 1, NULL, NULL),
	(2, 0, 1, 1, 0, 2, NULL, NULL);

-- Copiando dados para a tabela db_ecommerce.products: ~2 rows (aproximadamente)
INSERT INTO `products` (`product_id`, `product_name`, `product_code`, `product_tags`, `product_colors`, `product_short_description`, `product_long_description`, `product_slug`, `product_price`, `product_thumbnail`, `product_status`, `product_quantity`, `sub_category_id`, `brand_id`, `vendor_id`, `created_at`, `updated_at`) VALUES
	(1, 'iPhone 15 Pro Max', 'APP-IPH15PM', 'smartphone, apple, ios', 'Titanium, Black, Blue', 'O iPhone mais poderoso com chip A17 Pro.', 'Experiência completa com câmera de 48MP e acabamento em titânio aeroespacial.', 'iphone-15-pro-max', 9899, 'iphone15.jpg', 1, 50, 1, 1, 1, '2026-02-22 01:48:26', '2026-02-22 01:48:26'),
	(2, 'Tênis Air Max 270', 'NK-AM270', 'calçados, esporte, nike', 'White, Black/Red', 'Conforto e estilo para o seu dia a dia.', 'O Nike Air Max 270 traz uma unidade Air visível no calcanhar para amortecimento leve.', 'tenis-air-max-270', 799.9, 'airmax.jpg', 1, 120, 2, 3, 2, '2026-02-22 01:48:26', '2026-02-22 01:48:26');

-- Copiando dados para a tabela db_ecommerce.sub_categories: ~3 rows (aproximadamente)
INSERT INTO `sub_categories` (`sub_category_id`, `sub_category_name`, `sub_category_image`, `sub_category_slug`, `category_id`, `created_at`, `updated_at`) VALUES
	(1, 'Smartphones', NULL, 'smartphones', 1, NULL, NULL),
	(2, 'Calçados', NULL, 'calcados', 2, NULL, NULL),
	(3, 'Iluminação', NULL, 'iluminacao', 3, NULL, NULL);

-- Copiando dados para a tabela db_ecommerce.users: ~0 rows (aproximadamente)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `photo`, `address`, `phone_number`, `role`, `status`, `remember_token`, `created_at`, `updated_at`, `social_id`, `social_type`) VALUES
	(1, 'Admin', 'ad', 'admin@gmail.com', NULL, '$2y$12$M6rsOVWss37CwwlgCfC8W.Z5AsEgVcPBZJOtFAW0Y.MoH4gNRvt.6', NULL, NULL, NULL, 'admin', 1, NULL, NULL, NULL, NULL, NULL),
	(2, 'Vendor1', 'vd1', 'vendor1@gmail.com', NULL, '$2y$12$6SubvM9OZWtzFwZLJJWxD.NMtuiPo4T2adE5KK4kUq5Z7qB80P8im', NULL, NULL, NULL, 'vendor', 0, NULL, NULL, NULL, NULL, NULL),
	(3, 'Vendor2', 'vd2', 'vendor2@gmail.com', NULL, '$2y$12$LGyR.5dYlkpPK.icSuHLZ.A//jWJXycIWmHtWrHLEF9hZfH.HngIe', NULL, NULL, NULL, 'vendor', 0, NULL, NULL, NULL, NULL, NULL),
	(4, 'User1', 'us1', 'user1@gmail.com', NULL, '$2y$12$j2B4.sCD87/mMyrp1ynWl.vAnRLtzvuLd.bXWaFRGN/FPQ949SUs6', NULL, NULL, NULL, 'user', 0, NULL, NULL, NULL, NULL, NULL),
	(5, 'User2', 'us2', 'user2@gmail.com', NULL, '$2y$12$TgkLn6ewfWkoeI0TSrOp7.zHawQhWb.yM.q/fDWS5ijrfHrkTjCui', NULL, NULL, NULL, 'user', 0, NULL, NULL, NULL, NULL, NULL);

-- Copiando dados para a tabela db_ecommerce.vendor_shop: ~2 rows (aproximadamente)
INSERT INTO `vendor_shop` (`vendor_id`, `shop_name`, `shop_description`, `user_id`, `created_at`, `updated_at`) VALUES
	(1, 'Tech Master Store', 'Especialistas em eletrônicos de última geração.', 2, NULL, NULL),
	(2, 'Fashion Hub', 'As melhores tendências da moda mundial.', 3, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
