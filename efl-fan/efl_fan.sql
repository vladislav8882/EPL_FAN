-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Апр 08 2026 г., 14:12
-- Версия сервера: 8.0.30
-- Версия PHP: 8.0.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `efl_fan`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `shipping_address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL,
  `size` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` int DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`) VALUES
(1, 'Джерси Манчестер Сити', 3500, 'images/jersy.png'),
(2, 'Джерси Ливерпуль', 3400, 'images/jersy.png'),
(3, 'Джерси Челси', 3300, 'images/jersy.png'),
(4, 'Джерси Арсенал', 3200, 'images/jersy.png'),
(5, 'Джерси Манчестер Юнайтед', 3600, 'images/jersy.png'),
(6, 'Джерси Тоттенхэм', 3000, 'images/jersy.png'),
(7, 'Шарф Ливерпуль', 1500, 'images/jersy.png'),
(8, 'Шарф Арсенал', 1400, 'images/jersy.png'),
(9, 'Кепка Челси', 1200, 'images/jersy.png'),
(10, 'Кепка Ман Сити', 1300, 'images/jersy.png'),
(11, 'Мяч Premier League', 5000, 'images/jersy.png'),
(12, 'Флаг Манчестер Юнайтед', 2000, 'images/jersy.png'),
(13, 'Толстовка Манчестер Юнайтед', 4500, 'images/jersy.png'),
(14, 'Толстовка Манчестер Сити', 4500, 'images/jersy.png'),
(15, 'Толстовка Челси', 4500, 'images/jersy.png'),
(16, 'Толстовка Тоттенхэм', 4500, 'images/jersy.png'),
(17, 'Толстовка Ливерпуль', 4500, 'images/jersy.png'),
(18, 'Толстовка Арсенал', 4500, 'images/jersy.png'),
(19, 'Толстовка Астон Вилла', 4500, 'images/jersy.png'),
(20, 'Толстовка Тоттенхэм', 4500, 'images/jersy.png'),
(21, 'Толстовка Эвертон', 4500, 'images/jersy.png'),
(22, 'Толстовка Ньюкасл Юнайтед', 4500, 'images/jersy.png'),
(23, 'Толстовка Фулхэм', 4500, 'images/jersy.png'),
(24, 'Толстовка Борнмут', 4500, 'images/jersy.png'),
(25, 'Толстовка Вулверхэмптон', 4500, 'images/jersy.png'),
(26, 'Толстовка Кристал Пэлас', 4500, 'images/jersy.png'),
(27, 'Бомбер Арсенал', 5200, 'images/jersy.png'),
(28, 'Бомбер Манчестер Юнайтед', 5200, 'images/jersy.png'),
(29, 'Бомбер Манчестер Сити', 5200, 'images/jersy.png'),
(30, 'Бомбер Челси', 5200, 'images/jersy.png'),
(31, 'Форма Ливерпуль', 7000, 'images/jersy.png'),
(32, 'Форма Манчестер Юнайтед', 7000, 'images/jersy.png'),
(33, 'Форма Манчестер Сити', 7000, 'images/jersy.png'),
(34, 'Форма Челси', 7000, 'images/jersy.png'),
(35, 'Форма Арсенал', 7000, 'images/jersy.png'),
(36, 'Форма Тоттенхэм', 7000, 'images/jersy.png'),
(37, 'Рюкзак Тоттенхэм', 3900, 'images/jersy.png'),
(38, 'Шарф Манчестер Сити', 1600, 'images/jersy.png'),
(39, 'Шарф Астон Вилла', 1350, 'images/jersy.png'),
(40, 'Шарф Челси', 1350, 'images/jersy.png'),
(41, 'Шарф Манчестер Юнайтед', 1350, 'images/jersy.png'),
(42, 'Шарф Ливерпуль', 1350, 'images/jersy.png'),
(43, 'Кружка Ливерпуль', 800, 'images/jersy.png'),
(44, 'Кружка Челси', 800, 'images/jersy.png'),
(45, 'Кружка Кристал Пэлас', 800, 'images/jersy.png'),
(46, 'Кружка Манчестер Сити', 800, 'images/jersy.png'),
(47, 'Кепка Вест Хэм Юнайтед', 1250, 'images/jersy.png'),
(48, 'Кепка Тоттенхэм', 1250, 'images/jersy.png'),
(49, 'Кепка Ливерпуль', 1250, 'images/jersy.png'),
(50, 'Кепка Арсенал', 1250, 'images/jersy.png');

-- --------------------------------------------------------

--
-- Структура таблицы `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `roles`
--

INSERT INTO `roles` (`id`, `role`) VALUES
(1, 'Пользователь'),
(2, 'Администратор');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `fullname`, `password`, `email`, `phone`, `role_id`) VALUES
(3, 'ADDD', '', 'WWWW', 'wwwwww@gmail.com', '12312312334', 2);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT для таблицы `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

-- Структура таблицы `orders`
CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `shipping_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Структура таблицы `order_items`
CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Индексы для `orders`
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

-- Индексы для `order_items`
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

-- AUTO_INCREMENT для `orders`
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

-- AUTO_INCREMENT для `order_items`
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

-- Ограничения внешнего ключа для `orders`
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

-- Ограничения внешнего ключа для `order_items`
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
