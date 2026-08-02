-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.4
-- Время создания: Авг 02 2026 г., 15:45
-- Версия сервера: 8.4.4
-- Версия PHP: 8.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `study`
--

-- --------------------------------------------------------

--
-- Структура таблицы `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int NOT NULL,
  `id_film` int NOT NULL,
  `id_user` int NOT NULL,
  `assessment` int NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `id_film`, `id_user`, `assessment`, `description`) VALUES
(2, 2, 1, 7, 'fdh iudhfiudhf iuh fdiuhd iuhfoiudhfp'),
(4, 3, 1, 5, 'ds iusyhduihsdiu h s9du'),
(5, 4, 1, 8, 'nysiduf viusdhf viudhiudfh iudhfiu fdh ');

-- --------------------------------------------------------

--
-- Структура таблицы `film`
--

CREATE TABLE `film` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `film`
--

INSERT INTO `film` (`id`, `name`, `description`, `img`) VALUES
(2, 'film 3/1', 'шо твашо вашо', '4.jpg'),
(3, 'Фильм 3', 'jjdhiluv hfiudfh viudhvi iuhdfiuh iudfh iudh fiufdh iuh iuhoas jdpvnjkdnaipufh', '3.png'),
(4, 'Фильм 4', 'dskjj hosiidho psdh accouuhsdauohsduoasdh h oasdh sdah oaso udh uodahdhuhsp d upodas', '4.jpg'),
(5, 'film 1.1', 'dkj vncvoj ofdhondf ljjnd fljjndfoj', '1.png');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `surname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_admin` bit(1) NOT NULL DEFAULT b'0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `surname`, `login`, `password`, `remember_token`, `is_admin`, `created_at`, `updated_at`) VALUES
(1, 'аввмав', 'вамавм', 'asd', '$2y$10$7HWHM3yDlj5i2x2sT1VSqecWURN3TikK7r.kIPBJDSYGg0RYT.u5W', 'sVoxOogY9TcGiYKKqQAdySQ5i46OUZHDONWXtA0N90fVO5J1giuV393XqHNg', b'0', '2026-07-15 07:47:43', '2026-07-15 07:47:43'),
(2, 'авпвам', 'вамавм', 'sdvsdvs', '$2y$10$pHXjgMps.09s/bjRoEP2gemACsLkjXfs.YU5Ys6RhLqxHPulDB2VO', NULL, b'0', '2026-08-02 06:08:15', '2026-08-02 06:08:15'),
(3, 'авлдв', 'авлдв', 'ksdnmvojsfd', '$2y$10$15imkyXiHkqgB37q0o4Bl.W1lbLafsMu8pKBRuEXr7yBLYZArdYVy', NULL, b'1', '2026-08-02 06:47:18', '2026-08-02 06:47:18');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `feedbacks_ibfk_1` (`id_film`);

--
-- Индексы таблицы `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`login`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `film`
--
ALTER TABLE `film`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD CONSTRAINT `feedbacks_ibfk_1` FOREIGN KEY (`id_film`) REFERENCES `film` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `feedbacks_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
