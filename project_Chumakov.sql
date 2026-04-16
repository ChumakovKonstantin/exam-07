-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:3306
-- Время создания: Апр 16 2026 г., 17:31
-- Версия сервера: 10.6.22-MariaDB-0ubuntu0.22.04.1
-- Версия PHP: 8.1.2-1ubuntu2.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `project_Chumakov`
--

-- --------------------------------------------------------

--
-- Структура таблицы `Aeroporty`
--

CREATE TABLE `Aeroporty` (
  `id_aeroporta` int(11) NOT NULL,
  `nazvanie` varchar(150) NOT NULL,
  `gorod` varchar(100) NOT NULL,
  `kod_iata` varchar(3) NOT NULL,
  `strana` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `Aeroporty`
--

INSERT INTO `Aeroporty` (`id_aeroporta`, `nazvanie`, `gorod`, `kod_iata`, `strana`) VALUES
(1, 'Шереметьево', 'Москва', 'SVO', 'Россия'),
(2, 'Домодедово', 'Москва', 'DME', 'Россия'),
(3, 'Пулково', 'Санкт-Петербург', 'LED', 'Россия'),
(4, 'Сочи International', 'Сочи', 'AER', 'Россия'),
(5, 'Толмачёво', 'Новосибирск', 'OVB', 'Россия'),
(6, 'Кольцово', 'Екатеринбург', 'SVX', 'Россия');

-- --------------------------------------------------------

--
-- Структура таблицы `Bilety`
--

CREATE TABLE `Bilety` (
  `id_bileta` int(11) NOT NULL,
  `id_reysa` int(11) NOT NULL,
  `id_passazhira` int(11) NOT NULL,
  `mesto` varchar(10) NOT NULL,
  `klass` enum('economy','business') DEFAULT 'economy',
  `cena_na_moment_pokupki` decimal(10,2) NOT NULL,
  `data_pokupki` datetime DEFAULT current_timestamp(),
  `status` enum('active','refunded','used') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `Passazhiry`
--

CREATE TABLE `Passazhiry` (
  `id_passazhira` int(11) NOT NULL,
  `fio` varchar(150) NOT NULL,
  `pasport_dannye` varchar(50) NOT NULL,
  `telefon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `data_rozhdeniya` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `Passazhiry`
--

INSERT INTO `Passazhiry` (`id_passazhira`, `fio`, `pasport_dannye`, `telefon`, `email`, `data_rozhdeniya`) VALUES
(1, 'Иван Петров', '4510 123456', '+79001234567', 'ivan@mail.ru', '1990-05-15'),
(2, 'Мария Сидорова', '4510 234567', '+79007654321', 'maria@mail.ru', '1988-10-20'),
(3, 'Алексей Иванов', '4510 345678', '+79009998877', 'alex@mail.ru', '1995-03-10');

-- --------------------------------------------------------

--
-- Структура таблицы `Reysy`
--

CREATE TABLE `Reysy` (
  `id_reysa` int(11) NOT NULL,
  `nomer_reysa` varchar(20) NOT NULL,
  `id_samoleta` int(11) NOT NULL,
  `id_aeroporta_otpravleniya` int(11) NOT NULL,
  `id_aeroporta_pribytiya` int(11) NOT NULL,
  `vremya_otpravleniya` datetime NOT NULL,
  `vremya_pribytiya` datetime NOT NULL,
  `cena_ekonom` decimal(10,2) NOT NULL,
  `cena_biznes` decimal(10,2) NOT NULL,
  `status` enum('scheduled','boarding','departed','arrived','cancelled') DEFAULT 'scheduled'
) ;

--
-- Дамп данных таблицы `Reysy`
--

INSERT INTO `Reysy` (`id_reysa`, `nomer_reysa`, `id_samoleta`, `id_aeroporta_otpravleniya`, `id_aeroporta_pribytiya`, `vremya_otpravleniya`, `vremya_pribytiya`, `cena_ekonom`, `cena_biznes`, `status`) VALUES
(1, 'SU1000', 1, 1, 3, '2025-05-20 08:00:00', '2025-05-20 09:30:00', '4500.00', '12000.00', 'scheduled'),
(2, 'SU1001', 2, 3, 1, '2025-05-20 18:00:00', '2025-05-20 19:30:00', '4800.00', '12500.00', 'scheduled'),
(3, 'SU2000', 3, 1, 4, '2025-05-21 10:00:00', '2025-05-21 13:00:00', '8500.00', '25000.00', 'scheduled'),
(4, 'SU3000', 4, 5, 6, '2025-05-22 15:00:00', '2025-05-22 17:30:00', '6200.00', '18000.00', 'scheduled');

-- --------------------------------------------------------

--
-- Структура таблицы `Samolety`
--

CREATE TABLE `Samolety` (
  `id_samoleta` int(11) NOT NULL,
  `model` varchar(100) NOT NULL,
  `bortovoy_nomer` varchar(20) NOT NULL,
  `vmesimost` int(11) NOT NULL CHECK (`vmesimost` > 0),
  `god_vypuska` int(11) DEFAULT NULL,
  `status` enum('active','maintenance','retired') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `Samolety`
--

INSERT INTO `Samolety` (`id_samoleta`, `model`, `bortovoy_nomer`, `vmesimost`, `god_vypuska`, `status`) VALUES
(1, 'Boeing 737-800', 'RA-73001', 189, 2018, 'active'),
(2, 'Airbus A320neo', 'RA-32005', 180, 2020, 'active'),
(3, 'Boeing 777-300ER', 'RA-77712', 402, 2019, 'active'),
(4, 'Sukhoi Superjet 100', 'RA-89022', 98, 2021, 'active');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `Aeroporty`
--
ALTER TABLE `Aeroporty`
  ADD PRIMARY KEY (`id_aeroporta`),
  ADD UNIQUE KEY `kod_iata` (`kod_iata`);

--
-- Индексы таблицы `Bilety`
--
ALTER TABLE `Bilety`
  ADD PRIMARY KEY (`id_bileta`),
  ADD UNIQUE KEY `unique_seat_per_flight` (`id_reysa`,`mesto`),
  ADD KEY `id_passazhira` (`id_passazhira`);

--
-- Индексы таблицы `Passazhiry`
--
ALTER TABLE `Passazhiry`
  ADD PRIMARY KEY (`id_passazhira`),
  ADD UNIQUE KEY `pasport_dannye` (`pasport_dannye`);

--
-- Индексы таблицы `Reysy`
--
ALTER TABLE `Reysy`
  ADD PRIMARY KEY (`id_reysa`),
  ADD UNIQUE KEY `nomer_reysa` (`nomer_reysa`),
  ADD KEY `id_samoleta` (`id_samoleta`),
  ADD KEY `id_aeroporta_otpravleniya` (`id_aeroporta_otpravleniya`),
  ADD KEY `id_aeroporta_pribytiya` (`id_aeroporta_pribytiya`);

--
-- Индексы таблицы `Samolety`
--
ALTER TABLE `Samolety`
  ADD PRIMARY KEY (`id_samoleta`),
  ADD UNIQUE KEY `bortovoy_nomer` (`bortovoy_nomer`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `Aeroporty`
--
ALTER TABLE `Aeroporty`
  MODIFY `id_aeroporta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `Bilety`
--
ALTER TABLE `Bilety`
  MODIFY `id_bileta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `Passazhiry`
--
ALTER TABLE `Passazhiry`
  MODIFY `id_passazhira` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `Reysy`
--
ALTER TABLE `Reysy`
  MODIFY `id_reysa` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `Samolety`
--
ALTER TABLE `Samolety`
  MODIFY `id_samoleta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `Bilety`
--
ALTER TABLE `Bilety`
  ADD CONSTRAINT `Bilety_ibfk_1` FOREIGN KEY (`id_reysa`) REFERENCES `Reysy` (`id_reysa`),
  ADD CONSTRAINT `Bilety_ibfk_2` FOREIGN KEY (`id_passazhira`) REFERENCES `Passazhiry` (`id_passazhira`);

--
-- Ограничения внешнего ключа таблицы `Reysy`
--
ALTER TABLE `Reysy`
  ADD CONSTRAINT `Reysy_ibfk_1` FOREIGN KEY (`id_samoleta`) REFERENCES `Samolety` (`id_samoleta`),
  ADD CONSTRAINT `Reysy_ibfk_2` FOREIGN KEY (`id_aeroporta_otpravleniya`) REFERENCES `Aeroporty` (`id_aeroporta`),
  ADD CONSTRAINT `Reysy_ibfk_3` FOREIGN KEY (`id_aeroporta_pribytiya`) REFERENCES `Aeroporty` (`id_aeroporta`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
