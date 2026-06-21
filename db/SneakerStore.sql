-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3307
-- Время создания: Июн 21 2026 г., 20:48
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `SneakerStore`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Nike', '2026-02-21 16:30:24', '2026-04-08 12:28:51'),
(2, 'Adidas', '2026-02-21 16:30:24', '2026-02-21 16:30:24'),
(3, 'Asics', '2026-02-21 16:30:24', '2026-02-21 16:30:24'),
(4, 'Puma', '2026-02-21 16:30:24', '2026-02-21 16:30:24'),
(5, 'NewBalance', '2026-02-21 16:30:24', '2026-02-21 16:30:24'),
(6, 'Reebok', '2026-04-08 12:31:12', '2026-04-08 12:31:12');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_address` text,
  `contact_phone` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `shipping_address`, `contact_phone`, `created_at`) VALUES
(5, 3, '2800.00', 'shipped', 'Кривий Ріг, 18', '+380968430619', '2026-04-14 15:33:27'),
(6, 3, '1800.00', 'shipped', 'івф', 'іф', '2026-04-14 15:43:49'),
(7, NULL, '1800.00', 'pending', 'Кривий Ріг, 18', '+380968430619', '2026-04-14 15:48:03'),
(8, 3, '3010.00', 'delivered', 'Кривий Ріг, 18', '+380968430619', '2026-04-17 15:01:07'),
(9, 3, '5490.00', 'cancelled', 'Кривий Ріг, Відділення №18 (до 30 кг на одне місце): просп. Центральний, 10а', '+380111111111', '2026-05-18 17:34:44'),
(10, 3, '2300.00', 'pending', 'Кривий Ріг, Відділення №1: вул. 129-ї бригади територіальної оборони, 123б', '+380968430619', '2026-06-02 15:39:46'),
(11, 3, '4600.00', 'paid', 'Крогулець, Пункт приймання-видачі (до 30 кг): вул. Центральна, 5', '+380968430619', '2026-06-02 15:40:28');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `size_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price_at_purchase` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `size_id`, `quantity`, `price_at_purchase`) VALUES
(7, 5, 13, 6, 1, '2800.00'),
(8, 6, 15, 3, 1, '1800.00'),
(9, 7, 15, 3, 1, '1800.00'),
(10, 8, 16, 2, 1, '3010.00'),
(11, 9, 14, 6, 1, '2490.00'),
(12, 9, 9, 6, 1, '3000.00'),
(13, 10, 8, 1, 1, '2300.00'),
(14, 11, 8, 1, 2, '2300.00');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `gender` enum('male','female','unisex') DEFAULT 'unisex',
  `model_name` varchar(255) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency` char(3) DEFAULT 'UAH',
  `description` text,
  `model_3d_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `category_id`, `gender`, `model_name`, `sku`, `price`, `currency`, `description`, `model_3d_path`, `is_active`, `created_at`, `updated_at`) VALUES
(8, 2, 'unisex', 'GAZELLE зимові замшеві', 'ADGAWI', '2300.00', 'UAH', 'повністю НАТУРАЛЬНА італійська замша\n\nхутро — натуральна шерсть\n\nпідошва — ТЕП + поліуретан (зносостійка та нековзна)\n\nзручні, теплі та якісні черевики\n\n100% задоволені покупкою!\n\nфото оригінал', NULL, 1, '2026-04-08 12:35:25', '2026-04-14 13:35:03'),
(9, 3, 'unisex', 'GEL-NYC', 'ASGELWH', '3000.00', 'UAH', 'ТОП якість товару.\nВерх: ШКІРА, НАТУРАЛЬНИЙ ЗАМШ.\nШнурівка.\nМяка підошва.\nСезон: Осінь \\ Літо \\ Весна.\nВиробник Вєтнам.', NULL, 1, '2026-04-08 12:37:56', '2026-04-14 13:35:54'),
(10, 5, 'unisex', '2002R темно-сірий', 'NB2002RDRGR', '2850.00', 'UAH', 'Зручні універсальні кросівки, чудово підійдуть як для занять спортом так і звичайного повсякденого використання. Матеріали взуття забезпечують хорошу вентиляцію, а підошва з мягкої піни забезпечує комфорт навіть під час довгих прогулянок в спекотну погоду.  ', NULL, 1, '2026-04-08 12:40:07', '2026-04-14 13:36:31'),
(11, 1, 'unisex', 'SB Dunk LOW The North Face', 'NISBTNF', '2490.00', 'UAH', 'Кросівки Nike SB Dunk Low The North Face виконані у ретро стилі з акцентом на деталях. Верх із натуральної замші в сірих тонах. Підошва із гуми забезпечує комфорт і зчеплення. Підкладка з текстилю для додаткового комфорту. Дрібні деталі можуть різнитися залежно від поставки.', NULL, 1, '2026-04-08 12:42:41', '2026-04-14 13:37:15'),
(12, 4, 'unisex', 'Suede XL White', 'PSXLWH', '2890.00', 'UAH', 'Матеріал : Замша, кожа\n\nВиробник : Вьетнам', NULL, 1, '2026-04-08 12:44:48', '2026-04-14 13:37:48'),
(13, 5, 'unisex', '1906R Black демісезонні', 'NB1906RDE', '2800.00', 'UAH', 'Пропонуємо чоловічі кросівки New Balance 1906R — ідеальне поєднання стилю та функціональності. Красиві, зручні та комфортні виготовлені з використанням високоякісних матеріалів,  , які забезпечують міцність, довговічність взуття. Крім того, вони мають зручну підошву комбіновану, з характерним протектором, яка забезпечує чудову амортизацію та підтримку стопи. А сучасний і стильний дизайн кросівок підходить для будь-якого повсякденного образу. ', NULL, 1, '2026-04-13 15:40:27', '2026-04-14 13:38:18'),
(14, 1, 'unisex', 'Nike SB Dunk Brown', 'NISBDBR', '2490.00', 'UAH', 'Матеріал : Кожа\n\nВиробник : Вьетнам', NULL, 1, '2026-04-13 15:44:36', '2026-04-14 13:39:28'),
(15, 2, 'unisex', 'Campus 00S BLACK WHITE 80', 'ADCA00BLWH', '1800.00', 'UAH', '- Сезон: демісезонні\n- Виробник фабричний В\'єтнам\n- Матеріал: замша\n- Підошва: піна в поєднанні з пористою гумою \n- У комплекті фірмова коробка', NULL, 1, '2026-04-13 15:48:57', '2026-04-14 13:39:55'),
(16, 4, 'female', 'Speedcat OG', 'PUSPOGVLSH', '3010.00', 'UAH', 'Матеріал: шкіра, текстиль, замша.', NULL, 1, '2026-04-14 13:44:28', '2026-04-14 13:44:28');

-- --------------------------------------------------------

--
-- Структура таблицы `product_images`
--

CREATE TABLE `product_images` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `is_main` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `is_main`, `created_at`) VALUES
(16, 8, 'Images/GAZELLE_зимові_замшеві_1e7f391d-5b09-4716-acb5-dac47e305432_1.png', 1, '2026-04-08 12:35:25'),
(17, 8, 'Images/GAZELLE_зимові_замшеві_368f0651-368b-4832-be50-41dbe7e84ba3_2.png', 0, '2026-04-08 12:35:25'),
(18, 8, 'Images/GAZELLE_зимові_замшеві_3ea93892-d920-447e-b06c-0fc6d2283db4_3.png', 0, '2026-04-08 12:35:26'),
(19, 9, 'Images/GEL-NYC_bbec304b-2848-4ff7-a9d4-6c35e4654937_1.png', 1, '2026-04-08 12:37:56'),
(20, 9, 'Images/GEL-NYC_740ef3a2-b193-40f1-8835-e48b868f3faa_2.png', 0, '2026-04-08 12:37:56'),
(21, 9, 'Images/GEL-NYC_22a333cf-00af-4033-a6e1-4456be7dff9e_3.png', 0, '2026-04-08 12:37:56'),
(22, 10, 'Images/2002R_темно-сірий_75632c51-03f3-462c-a99a-76ed70fa2d77_1.png', 1, '2026-04-08 12:40:07'),
(23, 10, 'Images/2002R_темно-сірий_13de6375-9ef8-4d22-9a70-febad0fb7fe5_2.png', 0, '2026-04-08 12:40:07'),
(24, 10, 'Images/2002R_темно-сірий_f882ffc0-a1ad-467b-9804-b7fbf40cd462_3.png', 0, '2026-04-08 12:40:07'),
(25, 11, 'Images/SB_Dunk_LOW_The_North_Face_64eda004-a08d-4ed7-81a5-ed364125cb1e_1.png', 1, '2026-04-08 12:42:41'),
(26, 11, 'Images/SB_Dunk_LOW_The_North_Face_e5fb9609-7069-4c13-93a6-86275ba14d7d_2.png', 0, '2026-04-08 12:42:41'),
(27, 11, 'Images/SB_Dunk_LOW_The_North_Face_87e47b8d-cf23-4ad5-b8ea-7dd6f7f0517b_3.png', 0, '2026-04-08 12:42:41'),
(28, 12, 'Images/Suede_XL_White_0b0236db-f2cc-4996-ab32-d5d1b92b1440_1.png', 1, '2026-04-08 12:44:48'),
(29, 12, 'Images/Suede_XL_White_7b566c8b-4d4c-4507-b67f-7940311a6844_2.png', 0, '2026-04-08 12:44:48'),
(30, 12, 'Images/Suede_XL_White_3ceb2d56-9a17-47e8-baaa-a2878a531f0d_3.png', 0, '2026-04-08 12:44:48'),
(31, 13, 'Images/1906R_Black_демісезонні_9c91faaf-31bf-4386-8df5-bbca3a6c9427_1.png', 1, '2026-04-13 15:40:27'),
(32, 13, 'Images/1906R_Black_демісезонні_f6a97be0-fe8c-4fe1-af8f-681cb3581c9f_2.png', 0, '2026-04-13 15:40:27'),
(33, 13, 'Images/1906R_Black_демісезонні_90ff6333-b96c-41b7-8c2b-a21ab7ef97ac_3.png', 0, '2026-04-13 15:40:27'),
(34, 14, 'Images/Nike_SB_Dunk_Brown_f5ba0768-48d3-44e2-a797-75ea8dd93994_1.png', 1, '2026-04-13 15:44:36'),
(35, 14, 'Images/Nike_SB_Dunk_Brown_b80999be-02c9-43ef-9c92-2f247cf61851_2.png', 0, '2026-04-13 15:44:36'),
(36, 14, 'Images/Nike_SB_Dunk_Brown_9ad406c1-6ad6-486e-959d-eb6c5e40811b_3.png', 0, '2026-04-13 15:44:36'),
(37, 15, 'Images/Campus_00S_BLACK_WHITE_80_634cd4ef-a145-42cb-a5b3-d4a4905475e3_1.png', 1, '2026-04-13 15:48:57'),
(38, 15, 'Images/Campus_00S_BLACK_WHITE_80_ef0b0812-c8e8-4d5a-9cb0-9fe6578428c2_2.png', 0, '2026-04-13 15:48:57'),
(39, 15, 'Images/Campus_00S_BLACK_WHITE_80_1328469b-746c-4cac-be6b-57506b2665d5_3.png', 0, '2026-04-13 15:48:57'),
(40, 16, 'Images/Speedcat_OG_cf3ee00e-5c1a-4074-8d54-e0908126be45_1.png', 1, '2026-04-14 13:44:28'),
(41, 16, 'Images/Speedcat_OG_d453171b-dcec-413b-a5c8-55811f588b89_2.png', 0, '2026-04-14 13:44:28'),
(42, 16, 'Images/Speedcat_OG_e1c6efd4-78ed-49b2-a19f-3471ddb0d4a8_3.png', 0, '2026-04-14 13:44:28');

-- --------------------------------------------------------

--
-- Структура таблицы `product_inventory`
--

CREATE TABLE `product_inventory` (
  `product_id` int NOT NULL,
  `size_id` int NOT NULL,
  `stock_quantity` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `product_inventory`
--

INSERT INTO `product_inventory` (`product_id`, `size_id`, `stock_quantity`) VALUES
(8, 1, 0),
(8, 2, 4),
(8, 3, 7),
(9, 4, 4),
(9, 5, 20),
(9, 6, 9),
(9, 7, 18),
(13, 1, 30),
(13, 2, 20),
(13, 3, 20),
(13, 4, 20),
(13, 5, 20),
(13, 6, 20),
(13, 7, 20),
(14, 1, 10),
(14, 2, 10),
(14, 3, 10),
(14, 4, 10),
(14, 5, 10),
(14, 6, 10),
(14, 7, 10),
(15, 1, 20),
(15, 2, 20),
(15, 3, 20),
(15, 4, 20),
(15, 5, 20),
(15, 6, 20),
(15, 7, 20),
(16, 1, 10),
(16, 2, 10),
(16, 3, 10);

-- --------------------------------------------------------

--
-- Структура таблицы `sizes`
--

CREATE TABLE `sizes` (
  `id` int NOT NULL,
  `size_value` decimal(3,1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `sizes`
--

INSERT INTO `sizes` (`id`, `size_value`) VALUES
(1, '38.0'),
(2, '39.0'),
(3, '40.0'),
(4, '41.0'),
(5, '42.0'),
(6, '43.0'),
(7, '44.0');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `address` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `phone`, `role`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@sneakershop.com', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', NULL, 'admin', NULL, '2026-02-21 15:30:31', '2026-02-21 15:30:31'),
(3, 'Максим Міщенко', 'mmishenko850@gmail.com', '$2y$10$VghDabnMt2yuDc/hbrlJ8.tcxVvSkkaPSn9Efli2Or0PSLTd3vGg.', NULL, 'customer', NULL, '2026-04-13 15:36:09', '2026-04-13 15:36:09');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_user` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_items_order` (`order_id`),
  ADD KEY `fk_items_product` (`product_id`),
  ADD KEY `fk_items_size` (`size_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_products_category` (`category_id`);

--
-- Индексы таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_images_product` (`product_id`);

--
-- Индексы таблицы `product_inventory`
--
ALTER TABLE `product_inventory`
  ADD PRIMARY KEY (`product_id`,`size_id`),
  ADD KEY `idx_inventory_size` (`size_id`);

--
-- Индексы таблицы `sizes`
--
ALTER TABLE `sizes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `size_value` (`size_value`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT для таблицы `sizes`
--
ALTER TABLE `sizes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `fk_items_size` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`);

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_image_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_inventory`
--
ALTER TABLE `product_inventory`
  ADD CONSTRAINT `fk_inv_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_inv_size` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
