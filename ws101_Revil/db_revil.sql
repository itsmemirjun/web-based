-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 15, 2026 at 12:51 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_revil`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `firstname` varchar(50) NOT NULL,
  `middlename` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contactno` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `address`, `email`, `contactno`, `username`, `password`, `created_at`) VALUES
(4, 'OTEN', '', 'dsa', '', 'war12@gmail.com', '019237123', 'jl1234', '94cecfda203da3a73b4e9c6613f16a2431921e53', '2026-05-15 14:24:18'),
(9, 'JP', '', 's', '', 'ercillojohnpaul6@gmail.com', '909234623', 'wee123', 'ed281670597b8e4d873985cd7c889959f63c0371', '2026-05-15 16:51:59'),
(12, 'Mirjun', '', 'Revil', '', 'kovmosh@gmail.com', '09995763229', 'kj', '29b418fdb7f087a581c5c87e40a24226639e56db', '2026-05-15 17:14:08'),
(13, 'Mirjun', '', 'chuo', '', 'kingsmansefdp@gmail.com', '09995053228', 'kjjj', 'b43f65114a85f96e01934ad6e9854bf7b4f02a6b', '2026-05-15 17:30:14'),
(20, 'JL', '', 'Revil', '', 'revilmirjun@gmail.com', '09995053229', 'kjl12', '365423916b667e55ff91680982efee2264bc7011', '2026-05-15 20:05:04'),
(21, 'jakal', '', 'lee', '', 'jhezhellibres2@gmail.com', '09995763229', 'jakal', '7757acb5965b313a4d37235c5c051a211e659bf9', '2026-05-15 20:11:40');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
