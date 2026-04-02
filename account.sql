-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2024 at 09:13 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `account`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `username` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `confirmPassword` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`username`, `email`, `password`, `confirmPassword`) VALUES
('Alex', 'alex@gmail.com', '$2y$10$z2Pk9ylVc13yT5DRLPvbQu5PRv.TpXuaT1dREfHMBMUJjSikB.nwC', ''),
('Cosmin', 'cosmin@yahoo.com', '$2y$10$HB699Q8luXxpqGsqd3nWiuLMLau2wXAMtYrAlTfYgEUEJ6RQpNUEC', ''),
('Delia', 'delia@gmail.com', '$2y$10$0qKfzSEEOJFx37fhdNAxku4etEdJJqWBN5QeVMLdCIPe4j8exPfKa', ''),
('Francisc', 'niss.francisc.cristian@gmail.com', '$2y$10$jBelHuyadgECq/3vJXCs2.0jWRT4cTFu/5K.zNnbLCld98CCbITLi', ''),
('Maria', 'maria@yahoo.com', '$2y$10$7KFpeFexdYRF.rhbrun5aeNxoc35zXe.hmL21l5rVkED3j0/Ejc8.', ''),
('Nico', 'nico@yahoo.com', '$2y$10$7KyEzWZYQxNIS4Ll0kgu7.0wLvDgWXF4bsRzYdFhRfkobM6F5kdlu', ''),
('Vlad', 'vlad@yahoo.com', '$2y$10$XINJXFPeXJ45Qq0xmqVUNODDQMLB15gxNLky9RGMzbX32wpiVcmUG', '');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `username` text NOT NULL,
  `announcement` text NOT NULL,
  `id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`username`, `announcement`, `id`, `created_at`) VALUES
('Delia', 'I will be watching, \"Challengers\" on the 1st of June at 7pm, you can contact me at:', 0, '2024-05-27 22:12:33'),
('Francisc', 'Hi, I\'m gonna host a watch party for \"A hard day\'s night\" on the 31st of May, around 8:30pm, you can join the watch party\'s group chat here:', 0, '2024-05-27 22:18:37'),
('Alex', 'Im gonna be hosting a group watch for \"Girl, Interrupted\" on the 30th of May, maybe around 3-4pm, you can contact me here:', 0, '2024-05-27 22:29:39'),
('Cosmin', 'June 5th, I will be watching \"The Beekeeper\", you can join the watch party here: ', 0, '2024-05-27 22:34:40');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `username` varchar(50) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `movie_title` varchar(255) NOT NULL,
  `movie_poster` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`username`, `movie_id`, `movie_title`, `movie_poster`) VALUES
('Francisc', 311, 'Once Upon a Time in America', 'https://image.tmdb.org/t/p/w500//i0enkzsL5dPeneWnjl1fCWm6L7k.jpg'),
('Delia', 3558, 'Girl, Interrupted', 'https://image.tmdb.org/t/p/w500//dOBdatHIVppvmRFw2z7bf9VKJr9.jpg'),
('Delia', 531428, 'Portrait of a Lady on Fire', 'https://image.tmdb.org/t/p/w500//2LquGwEhbg3soxSCs9VNyh5VJd9.jpg'),
('Delia', 814776, 'Bottoms', 'https://image.tmdb.org/t/p/w500//jeyTQrNEpyE1LZIgVlswYh3sc34.jpg'),
('Delia', 12155, 'Alice in Wonderland', 'https://image.tmdb.org/t/p/w500//o0kre9wRCZz3jjSjaru7QU0UtFz.jpg'),
('Francisc', 489, 'Good Will Hunting', 'https://image.tmdb.org/t/p/w500//bABCBKYBK7A5G1x0FzoeoNfuj2.jpg'),
('Francisc', 9571, 'Dazed and Confused', 'https://image.tmdb.org/t/p/w500//msG9awbLhVZwv1Eh9Ge7SofMexW.jpg'),
('Francisc', 1878, 'Fear and Loathing in Las Vegas', 'https://image.tmdb.org/t/p/w500//tisNLcMkxryU2zxhi0PiyDFqhm0.jpg'),
('Alex', 372058, 'Your Name.', 'https://image.tmdb.org/t/p/w500//q719jXXEzOoYaps6babgKnONONX.jpg'),
('Alex', 72710, 'The Host', 'https://image.tmdb.org/t/p/w500//1mfIZw6WgkCX310eoe0Ys14c3Fi.jpg'),
('Maria', 764, 'The Evil Dead', 'https://image.tmdb.org/t/p/w500//uYxQ6xhP3WjqPZtxyAOnZQWnZqn.jpg'),
('Maria', 16938, 'Black Christmas', 'https://image.tmdb.org/t/p/w500//qqO98sdPgptFgCua3Z4uZDuPcmP.jpg'),
('Maria', 680, 'Pulp Fiction', 'https://image.tmdb.org/t/p/w500//d5iIlFn5s0ImszYzBPb8JPIfbXD.jpg'),
('Maria', 600, 'Full Metal Jacket', 'https://image.tmdb.org/t/p/w500//kMKyx1k8hWWscYFnPbnxxN4Eqo4.jpg'),
('Alex', 22, 'Pirates of the Caribbean: The Curse of the Black Pearl', 'https://image.tmdb.org/t/p/w500//z8onk7LV9Mmw6zKz4hT6pzzvmvl.jpg'),
('Alex', 120, 'The Lord of the Rings: The Fellowship of the Ring', 'https://image.tmdb.org/t/p/w500//6oom5QYQ2yQTMJIbnvbkBL9cHo6.jpg'),
('Cosmin', 603692, 'John Wick: Chapter 4', 'https://image.tmdb.org/t/p/w500//vZloFAK7NmvMGKE7VkF5UHaz0I.jpg'),
('Cosmin', 457232, 'Lamborghini: The Man Behind the Legend', 'https://image.tmdb.org/t/p/w500//RKgnYLhCNGCUkrhiCRrs40rEHe.jpg'),
('Cosmin', 343668, 'Kingsman: The Golden Circle', 'https://image.tmdb.org/t/p/w500//34xBL6BXNYFqtHO9zhcgoakS4aP.jpg'),
('Cosmin', 291805, 'Now You See Me 2', 'https://image.tmdb.org/t/p/w500//A81kDB6a1K86YLlcOtZB27jriJh.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`username`(20));
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
