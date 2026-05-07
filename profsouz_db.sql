-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.2
-- Время создания: Апр 19 2026 г., 23:28
-- Версия сервера: 8.2.0
-- Версия PHP: 8.1.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `profsouz_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `events`
--

CREATE TABLE `events` (
  `id` int NOT NULL,
  `date` date NOT NULL,
  `is_holiday` tinyint DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `user_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `events`
--

INSERT INTO `events` (`id`, `date`, `is_holiday`, `title`, `description`, `user_id`, `created_at`, `updated_at`) VALUES
(1, '2026-01-09', 1, NULL, 'drfg', NULL, '2026-03-30 13:21:07', '2026-03-30 13:21:07'),
(2, '2026-04-06', 0, 'отчёт', 'отчёт', NULL, '2026-03-30 14:22:22', '2026-03-30 14:23:16'),
(3, '2026-08-10', 0, 'ть', 'ть', NULL, '2026-03-30 17:42:32', '2026-03-30 17:42:32'),
(4, '2026-03-31', 0, 'Поздравление с 8 Марта!', 'ыкпкапкепавапр', NULL, '2026-03-31 08:51:59', '2026-03-31 08:54:35');

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `views` int DEFAULT '0',
  `is_published` tinyint(1) DEFAULT '1',
  `user_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `tags`, `views`, `is_published`, `user_id`, `created_at`, `updated_at`) VALUES
(25, 'Конкурс «Лучший по профессии» стартует в апреле', '<span style=\"color: rgb(15, 17, 21); font-family: quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px;\">Приглашаем всех желающих принять участие в ежегодном конкурсе профессионального мастерства. Номинации: «Лучший оператор», «Лучший слесарь», «Лучший инженер». Заявки принимаются до 10 апреля в профкоме.</span><div><span style=\"color: rgb(15, 17, 21); font-family: quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px;\"><br></span></div>', 'конкурс', 0, 1, 1, '2026-03-30 18:23:11', '2026-03-30 18:23:11'),
(27, 'Конкурс рисунков «Моя семья» – приглашаем детей сотрудников', '<span style=\"color: rgb(15, 17, 21); font-family: quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px;\">Детский творческий конкурс, посвящённый Международному дню семьи, пройдёт с 1 по 15 мая. Работы принимаются в профкоме. Победителей ждут призы!</span>', 'конкурс', 0, 1, 1, '2026-03-30 18:25:02', '2026-03-30 18:25:02'),
(28, 'Сотрудник года – 2025: итоги голосования', '<span style=\"color: rgb(15, 17, 21); font-family: quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px;\">По итогам ежегодного голосования звание «Сотрудник года» присвоено слесарю КИПиА Чайковского ЛПУМГ Ивану Петрову. Поздравляем Ивана и желаем дальнейших успехов!</span>', 'новости', 0, 1, 1, '2026-03-30 18:25:38', '2026-03-30 18:25:38'),
(29, 'День здоровья – 2026: сотрудники вышли на спортивную эстафету', '<span style=\"color: rgb(15, 17, 21); font-family: quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px;\">15 марта на стадионе «Энергия» состоялась ежегодная спортивная эстафета, организованная профсоюзным комитетом. В соревнованиях приняли участие 12 команд от разных филиалов. Победителем стала команда Чайковского ЛПУМГ. Все участники получили памятные подарки.</span>', 'новости, спорт', 0, 1, 1, '2026-03-30 18:26:31', '2026-03-30 18:26:31'),
(30, 'График отпусков на 2026 год опубликован', '<pre style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 13px; line-height: 22px; font-family: Menlo, Monaco, Consolas, &quot;Cascadia Mono&quot;, &quot;Ubuntu Mono&quot;, &quot;DejaVu Sans Mono&quot;, &quot;Liberation Mono&quot;, &quot;JetBrains Mono&quot;, &quot;Fira Code&quot;, Cousine, &quot;Roboto Mono&quot;, &quot;Courier New&quot;, Courier, sans-serif, system-ui; overflow: auto; text-wrap-mode: wrap; word-break: break-all; padding: 16px; color: rgb(15, 17, 21);\">Уважаемые сотрудники! Профсоюзный комитет информирует об утверждении графика отпусков на 2026 год.</pre><pre style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 13px; line-height: 22px; font-family: Menlo, Monaco, Consolas, &quot;Cascadia Mono&quot;, &quot;Ubuntu Mono&quot;, &quot;DejaVu Sans Mono&quot;, &quot;Liberation Mono&quot;, &quot;JetBrains Mono&quot;, &quot;Fira Code&quot;, Cousine, &quot;Roboto Mono&quot;, &quot;Courier New&quot;, Courier, sans-serif, system-ui; overflow: auto; text-wrap-mode: wrap; word-break: break-all; padding: 16px; color: rgb(15, 17, 21);\"><table border=\"1\"><tbody><tr><th>Подразделение</th><th>Период отпуска</th><th>Количество сотрудников</th></tr><tr><td>Администрация</td><td>Июнь-август</td><td>45</td></tr><tr><td>Чайковское ЛПУМГ</td><td>Май-сентябрь</td><td>78</td></tr><tr><td>Пермское ЛПУМГ</td><td>Июнь-сентябрь</td><td>62</td></tr><tr><td>Управление связи</td><td>Июль-август</td><td>34</td></tr><tr><td>ИТЦ</td><td>Июнь-сентябрь</td><td>28</td></tr></tbody></table><pre style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; line-height: 22px; font-family: Menlo, Monaco, Consolas, &quot;Cascadia Mono&quot;, &quot;Ubuntu Mono&quot;, &quot;DejaVu Sans Mono&quot;, &quot;Liberation Mono&quot;, &quot;JetBrains Mono&quot;, &quot;Fira Code&quot;, Cousine, &quot;Roboto Mono&quot;, &quot;Courier New&quot;, Courier, sans-serif, system-ui; overflow: auto; text-wrap-mode: wrap; word-break: break-all; padding: 16px;\">Важно: Заявления на перенос отпуска принимаются до 1 мая 2026 года в отделе кадров (каб. 110).</pre></pre>', 'график, объявление', 0, 1, 1, '2026-03-30 18:36:45', '2026-03-30 18:36:45'),
(36, 'Поздравление с 8 Марта!', '<pre style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 13px; line-height: 22px; font-family: Menlo, Monaco, Consolas, &quot;Cascadia Mono&quot;, &quot;Ubuntu Mono&quot;, &quot;DejaVu Sans Mono&quot;, &quot;Liberation Mono&quot;, &quot;JetBrains Mono&quot;, &quot;Fira Code&quot;, Cousine, &quot;Roboto Mono&quot;, &quot;Courier New&quot;, Courier, sans-serif, system-ui; overflow: auto; text-wrap-mode: wrap; word-break: break-all; padding: 16px; color: rgb(15, 17, 21);\"><pre style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; line-height: 22px; font-family: Menlo, Monaco, Consolas, &quot;Cascadia Mono&quot;, &quot;Ubuntu Mono&quot;, &quot;DejaVu Sans Mono&quot;, &quot;Liberation Mono&quot;, &quot;JetBrains Mono&quot;, &quot;Fira Code&quot;, Cousine, &quot;Roboto Mono&quot;, &quot;Courier New&quot;, Courier, sans-serif, system-ui; overflow: auto; text-wrap-mode: wrap; word-break: break-all; padding: 16px;\">Дорогие коллеги, женщины!</pre><pre style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; line-height: 22px; font-family: Menlo, Monaco, Consolas, &quot;Cascadia Mono&quot;, &quot;Ubuntu Mono&quot;, &quot;DejaVu Sans Mono&quot;, &quot;Liberation Mono&quot;, &quot;JetBrains Mono&quot;, &quot;Fira Code&quot;, Cousine, &quot;Roboto Mono&quot;, &quot;Courier New&quot;, Courier, sans-serif, system-ui; overflow: auto; text-wrap-mode: wrap; word-break: break-all; padding: 16px;\"><img src=\"https://3d-galleru.ru/cards/26/11/oq6z18wtvdbid27/8-marta-ulybok-radosti-dobra-i-vesennego-tepla.gif\" alt=\"открытка\" style=\"max-width: 100%; border-radius: 8px; margin: 10px 0px;\"><br></pre></pre><pre style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 13px; line-height: 22px; font-family: Menlo, Monaco, Consolas, &quot;Cascadia Mono&quot;, &quot;Ubuntu Mono&quot;, &quot;DejaVu Sans Mono&quot;, &quot;Liberation Mono&quot;, &quot;JetBrains Mono&quot;, &quot;Fira Code&quot;, Cousine, &quot;Roboto Mono&quot;, &quot;Courier New&quot;, Courier, sans-serif, system-ui; overflow: auto; text-wrap-mode: wrap; word-break: break-all; padding: 16px; color: rgb(15, 17, 21);\">Поздравляю вас с Международным женским днём! Спасибо вам за вашу заботу, мудрость и тепло, которое вы дарите каждый день. Пусть весна принесёт в ваши дома уют, а в души – гармонию! Желаю здоровья, счастья и исполнения самых заветных желаний!\r\n\r\nС уважением, Иван Петров, председатель профсоюзного комитета</pre>', 'поздравление, праздник', 0, 1, 1, '2026-03-30 19:12:03', '2026-03-30 19:12:03');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','editor','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$yPbsr7HVx47dlpMOrFOf3OfF2uWSoBAH5Fqy0tXhtaA5BDIQJm5dS', 'Администратор', NULL, 'user', '2025-12-14 09:18:57', '2026-03-30 13:21:07');

-- --------------------------------------------------------

--
-- Структура таблицы `widgets`
--

CREATE TABLE `widgets` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `sections` text,
  `content` text NOT NULL,
  `link` varchar(500) DEFAULT NULL,
  `link_class` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `section` varchar(100) DEFAULT 'main',
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `widgets`
--

INSERT INTO `widgets` (`id`, `title`, `sections`, `content`, `link`, `link_class`, `status`, `section`, `sort_order`, `created_at`, `updated_at`) VALUES
(17, '!!', 'Администрация', '<img src=\"uploads/1776243512_5395.jpg\" alt=\"Изображение\" style=\"max-width: 100%; border-radius: 8px; margin: 10px 0px;\"><br>', '', '', 'active', 'main', 1, '2026-04-15 08:58:44', '2026-04-15 08:59:15'),
(18, '!!', 'Администрация,Все филиалы', '<br><img src=\"uploads/1776511598_8244.png\" alt=\"Изображение\" style=\"max-width: 100%; border-radius: 8px; margin: 10px 0px;\"><br>', 'https://www.twitch.tv/nikkisirens', NULL, 'active', 'main', 3, '2026-04-18 11:26:55', '2026-04-18 11:26:55'),
(19, '!!', 'Администрация,ОППО,ППО,СМУС,Алмазное ЛПУМГ,Бардымское ЛПУМГ,Березниковское ЛПУМГ,Воткинское ЛПУМГ,Горнозаводское ЛПУМГ,Гремячинское ЛПУМГ,Кунгурское ЛПУМГ', 'зщртльд', '', NULL, 'active', 'main', 1, '2026-04-18 12:50:55', '2026-04-18 12:50:55'),
(20, '!!', 'Администрация', '<ol><li>паи</li><li>дб</li><li>джю8</li></ol>', 'https://www.twitch.tv/nikkisirens', NULL, 'active', 'main', 4, '2026-04-19 17:27:15', '2026-04-19 17:27:15');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_ibfk_1` (`user_id`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `news_ibfk_1` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Индексы таблицы `widgets`
--
ALTER TABLE `widgets`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `events`
--
ALTER TABLE `events`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `widgets`
--
ALTER TABLE `widgets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
