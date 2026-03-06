-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 01 فبراير 2026 الساعة 18:06
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- Database: insecure_db
CREATE DATABASE IF NOT EXISTS insecure_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
use insecure_db;
-- --------------------------------------------------------

-- Users Table

CREATE TABLE users (
  id int(6) UNSIGNED NOT NULL,
  username varchar(30) NOT NULL,
  PASSWORD varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- إرجاع أو استيراد بيانات الجدول users

INSERT INTO users (id, username, PASSWORD) VALUES
(1, 'admin', '12345');


-- Indexes for table users

ALTER TABLE users
  ADD PRIMARY KEY (id);

-- AUTO_INCREMENT for table `users`

ALTER TABLE users
  MODIFY id int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
