-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 02:42 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stalphonsus`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `AttendanceID` int(11) NOT NULL,
  `PupilID` int(11) NOT NULL,
  `Date` date NOT NULL,
  `Notes` varchar(150) DEFAULT NULL,
  `Status` enum('Present','Absent','Late','Excused') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`AttendanceID`, `PupilID`, `Date`, `Notes`, `Status`) VALUES
(1, 1, '2025-09-01', 'On time', 'Present'),
(2, 2, '2025-09-01', 'Sick note', 'Excused'),
(3, 3, '2025-09-01', 'Overslept', 'Late'),
(4, 4, '2025-09-01', 'No note', 'Absent'),
(5, 5, '2025-09-01', 'On time', 'Present'),
(6, 6, '2025-09-01', 'On time', 'Present'),
(7, 7, '2025-09-01', 'On time', 'Present'),
(8, 8, '2025-09-01', 'On time', 'Present'),
(9, 9, '2025-09-01', 'On time', 'Present'),
(10, 10, '2025-09-01', 'Dentist', 'Excused'),
(11, 11, '2025-09-02', 'On time', 'Present'),
(12, 12, '2025-09-02', 'On time', 'Present'),
(13, 13, '2025-09-02', 'Bus late', 'Late'),
(14, 14, '2025-09-02', 'On time', 'Present'),
(15, 15, '2025-09-02', 'On time', 'Present'),
(16, 16, '2025-09-02', 'On time', 'Present'),
(17, 17, '2025-09-02', 'On time', 'Present'),
(18, 18, '2025-09-02', 'On time', 'Present'),
(19, 19, '2025-09-02', 'No note', 'Absent'),
(20, 20, '2025-09-02', 'On time', 'Present'),
(21, 21, '2025-09-03', 'On time', 'Present'),
(22, 22, '2025-09-03', 'On time', 'Present'),
(23, 23, '2025-09-03', 'On time', 'Present'),
(24, 24, '2025-09-03', 'On time', 'Present'),
(25, 25, '2025-09-03', 'On time', 'Present'),
(26, 26, '2025-09-03', 'On time', 'Present'),
(27, 27, '2025-09-03', 'On time', 'Present'),
(28, 28, '2025-09-03', 'On time', 'Present'),
(29, 29, '2025-09-03', 'On time', 'Present'),
(30, 30, '2025-09-03', 'On time', 'Present'),
(31, 1, '2025-09-04', 'On time', 'Present'),
(32, 2, '2025-09-04', 'On time', 'Present'),
(33, 3, '2025-09-04', 'On time', 'Present'),
(34, 4, '2025-09-04', 'Doctor', 'Excused'),
(35, 5, '2025-09-04', 'On time', 'Present'),
(36, 6, '2025-09-04', 'On time', 'Present'),
(37, 7, '2025-09-04', 'On time', 'Present'),
(38, 8, '2025-09-04', 'On time', 'Present'),
(39, 9, '2025-09-04', 'On time', 'Present'),
(40, 10, '2025-09-04', 'On time', 'Present'),
(41, 11, '2025-09-05', 'On time', 'Present'),
(42, 12, '2025-09-05', 'On time', 'Present'),
(43, 13, '2025-09-05', 'On time', 'Present'),
(44, 14, '2025-09-05', 'On time', 'Present'),
(45, 15, '2025-09-05', 'Stomach ache', 'Excused'),
(46, 16, '2025-09-05', 'On time', 'Present'),
(47, 17, '2025-09-05', 'On time', 'Present'),
(48, 18, '2025-09-05', 'On time', 'Present'),
(49, 19, '2025-09-05', 'On time', 'Present'),
(50, 20, '2025-09-05', 'On time', 'Present'),
(51, 21, '2025-09-06', 'On time', 'Present'),
(52, 22, '2025-09-06', 'On time', 'Present'),
(53, 23, '2025-09-06', 'On time', 'Present'),
(54, 24, '2025-09-06', 'On time', 'Present'),
(55, 25, '2025-09-06', 'On time', 'Present'),
(56, 26, '2025-09-06', 'On time', 'Present'),
(57, 27, '2025-09-06', 'On time', 'Present'),
(58, 28, '2025-09-06', 'On time', 'Present'),
(59, 29, '2025-09-06', 'On time', 'Present'),
(60, 30, '2025-09-06', 'On time', 'Present'),
(61, 1, '2025-09-07', 'On time', 'Present'),
(62, 2, '2025-09-07', 'On time', 'Present'),
(63, 3, '2025-09-07', 'On time', 'Present'),
(64, 4, '2025-09-07', 'On time', 'Present'),
(65, 5, '2025-09-07', 'On time', 'Present'),
(66, 6, '2025-09-07', 'On time', 'Present'),
(67, 7, '2025-09-07', 'On time', 'Present'),
(68, 8, '2025-09-07', 'On time', 'Present'),
(69, 9, '2025-09-07', 'On time', 'Present'),
(70, 10, '2025-09-07', 'On time', 'Present'),
(71, 11, '2025-09-08', 'On time', 'Present'),
(72, 12, '2025-09-08', 'On time', 'Present'),
(73, 13, '2025-09-08', 'On time', 'Present'),
(74, 14, '2025-09-08', 'On time', 'Present'),
(75, 15, '2025-09-08', 'On time', 'Present'),
(76, 16, '2025-09-08', 'On time', 'Present'),
(77, 17, '2025-09-08', 'On time', 'Present'),
(78, 18, '2025-09-08', 'On time', 'Present'),
(79, 19, '2025-09-08', 'On time', 'Present'),
(80, 20, '2025-09-08', 'On time', 'Present');

-- --------------------------------------------------------

--
-- Table structure for table `bookloans`
--

CREATE TABLE `bookloans` (
  `LoanID` int(11) NOT NULL,
  `BookID` int(11) NOT NULL,
  `PupilID` int(11) NOT NULL,
  `IssueDate` date NOT NULL,
  `ReturnDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookloans`
--

INSERT INTO `bookloans` (`LoanID`, `BookID`, `PupilID`, `IssueDate`, `ReturnDate`) VALUES
(1, 1, 1, '2025-09-05', '2025-09-12'),
(2, 2, 2, '2025-09-06', '2025-09-13'),
(3, 6, 3, '2025-09-06', '2025-09-20'),
(4, 10, 4, '2025-09-07', NULL),
(5, 16, 5, '2025-09-07', '2025-09-21'),
(6, 2, 6, '2025-09-08', '2025-09-15'),
(7, 6, 7, '2025-09-09', '2025-09-23'),
(8, 10, 8, '2025-09-09', '2025-09-18'),
(9, 16, 9, '2025-09-10', '2025-09-24'),
(10, 1, 10, '2025-09-10', '2025-09-17'),
(11, 3, 11, '2025-09-10', '2025-09-19'),
(12, 4, 12, '2025-09-11', '2025-09-20'),
(13, 5, 13, '2025-09-11', '2025-09-21'),
(14, 7, 14, '2025-09-12', '2025-09-26'),
(15, 8, 15, '2025-09-12', NULL),
(16, 9, 16, '2025-09-13', '2025-09-27'),
(17, 11, 17, '2025-09-13', '2025-09-22'),
(18, 12, 18, '2025-09-14', '2025-09-25'),
(19, 13, 19, '2025-09-14', '2025-09-28'),
(20, 14, 20, '2025-09-15', NULL),
(21, 15, 21, '2025-09-15', '2025-09-29'),
(22, 17, 22, '2025-09-16', '2025-09-30'),
(23, 18, 23, '2025-09-16', NULL),
(24, 19, 24, '2025-09-17', '2025-10-01'),
(25, 20, 25, '2025-09-17', '2025-10-02'),
(26, 21, 26, '2025-09-18', '2025-10-03'),
(27, 22, 27, '2025-09-18', '2025-10-04'),
(28, 23, 28, '2025-09-19', NULL),
(29, 24, 29, '2025-09-19', '2025-10-05'),
(30, 25, 30, '2025-09-20', '2025-10-06'),
(31, 26, 1, '2025-09-21', '2025-10-07'),
(32, 27, 2, '2025-09-21', NULL),
(33, 28, 3, '2025-09-22', '2025-10-08'),
(34, 29, 4, '2025-09-22', '2025-10-09'),
(35, 30, 5, '2025-09-23', '2025-10-10'),
(36, 29, 6, '2025-09-24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `ClassID` int(11) NOT NULL,
  `ClassName` enum('Reception','Year1','Year2','Year3','Year4','Year5','Year6') NOT NULL,
  `Capacity` int(11) NOT NULL CHECK (`Capacity` between 1 and 40),
  `TeacherID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`ClassID`, `ClassName`, `Capacity`, `TeacherID`) VALUES
(1, 'Reception', 30, 1),
(2, 'Year1', 28, 2),
(3, 'Year2', 25, 3),
(4, 'Year3', 27, 4),
(5, 'Year4', 26, 5),
(6, 'Year5', 29, 6),
(7, 'Year6', 30, 7);

-- --------------------------------------------------------

--
-- Table structure for table `dinnermoney`
--

CREATE TABLE `dinnermoney` (
  `PaymentID` int(11) NOT NULL,
  `PupilID` int(11) NOT NULL,
  `Amount` decimal(8,2) NOT NULL CHECK (`Amount` > 0),
  `DatePaid` date NOT NULL,
  `BalanceAfter` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dinnermoney`
--

INSERT INTO `dinnermoney` (`PaymentID`, `PupilID`, `Amount`, `DatePaid`, `BalanceAfter`) VALUES
(1, 1, 2.50, '2025-09-02', 20.00),
(2, 2, 3.00, '2025-09-02', 18.50),
(3, 3, 2.50, '2025-09-02', 21.00),
(4, 4, 2.50, '2025-09-02', 19.50),
(5, 5, 3.00, '2025-09-02', 17.00),
(6, 6, 2.50, '2025-09-03', 22.00),
(7, 7, 2.50, '2025-09-03', 23.00),
(8, 8, 3.00, '2025-09-03', 19.00),
(9, 9, 2.50, '2025-09-03', 20.50),
(10, 10, 2.50, '2025-09-03', 21.50),
(11, 11, 2.50, '2025-09-04', 22.50),
(12, 12, 3.00, '2025-09-04', 20.00),
(13, 13, 2.50, '2025-09-04', 21.50),
(14, 14, 2.50, '2025-09-04', 22.00),
(15, 15, 3.00, '2025-09-04', 19.50),
(16, 16, 2.50, '2025-09-05', 23.00),
(17, 17, 2.50, '2025-09-05', 24.50),
(18, 18, 3.00, '2025-09-05', 21.00),
(19, 19, 2.50, '2025-09-05', 22.50),
(20, 20, 2.50, '2025-09-05', 23.50),
(21, 21, 3.00, '2025-09-06', 24.00),
(22, 22, 2.50, '2025-09-06', 23.00),
(23, 23, 3.00, '2025-09-06', 25.00),
(24, 24, 3.00, '2025-09-06', 25.50),
(25, 25, 2.50, '2025-09-06', 22.50),
(26, 1, 3.00, '2025-09-08', 23.00),
(27, 2, 2.50, '2025-09-08', 21.00),
(28, 3, 3.00, '2025-09-08', 24.00),
(29, 4, 2.50, '2025-09-08', 22.00),
(30, 5, 2.50, '2025-09-08', 19.50),
(31, 6, 3.00, '2025-09-08', 25.00),
(32, 7, 2.50, '2025-09-08', 26.00),
(33, 8, 2.50, '2025-09-08', 21.50),
(34, 9, 3.00, '2025-09-08', 25.50),
(35, 10, 3.00, '2025-09-08', 26.50),
(36, 11, 2.50, '2025-09-09', 27.00),
(37, 12, 2.50, '2025-09-09', 22.50),
(38, 13, 3.00, '2025-09-09', 25.50),
(39, 14, 3.00, '2025-09-09', 25.00),
(40, 15, 2.50, '2025-09-09', 22.00),
(41, 16, 3.00, '2025-09-09', 28.00),
(42, 17, 3.00, '2025-09-09', 27.50),
(43, 18, 2.50, '2025-09-09', 23.50),
(44, 19, 3.00, '2025-09-09', 26.50),
(45, 20, 3.00, '2025-09-09', 26.50),
(46, 21, 2.50, '2025-09-10', 24.00),
(47, 22, 3.00, '2025-09-10', 20.50),
(48, 23, 2.50, '2025-09-10', 22.00),
(49, 24, 2.50, '2025-09-10', 22.50),
(50, 25, 3.00, '2025-09-10', 21.00);

-- --------------------------------------------------------

--
-- Table structure for table `librarybooks`
--

CREATE TABLE `librarybooks` (
  `BooksID` int(11) NOT NULL,
  `Title` varchar(80) NOT NULL,
  `Author` varchar(50) NOT NULL,
  `Status` enum('Available','Loaned','Lost') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `librarybooks`
--

INSERT INTO `librarybooks` (`BooksID`, `Title`, `Author`, `Status`) VALUES
(1, 'Matilda', 'Roald Dahl', 'Available'),
(2, 'Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 'Loaned'),
(3, 'Charlotte\'s Web', 'E.B. White', 'Available'),
(4, 'The Gruffalo', 'Julia Donaldson', 'Available'),
(5, 'The BFG', 'Roald Dahl', 'Available'),
(6, 'The Hobbit', 'J.R.R. Tolkien', 'Loaned'),
(7, 'Fantastic Mr Fox', 'Roald Dahl', 'Available'),
(8, 'Diary of a Wimpy Kid', 'Jeff Kinney', 'Available'),
(9, 'The Cat in the Hat', 'Dr. Seuss', 'Available'),
(10, 'The Lion, the Witch and the Wardrobe', 'C.S. Lewis', 'Loaned'),
(11, 'The Velveteen Rabbit', 'Margery Williams', 'Available'),
(12, 'Wonder', 'R.J. Palacio', 'Available'),
(13, 'The Tale of Peter Rabbit', 'Beatrix Potter', 'Available'),
(14, 'Goodnight Moon', 'Margaret Wise Brown', 'Available'),
(15, 'Green Eggs and Ham', 'Dr. Seuss', 'Available'),
(16, 'Percy Jackson: The Lightning Thief', 'Rick Riordan', 'Loaned'),
(17, 'The Secret Garden', 'Frances Hodgson Burnett', 'Available'),
(18, 'A Wrinkle in Time', 'Madeleine L\'Engle', 'Available'),
(19, 'Bridge to Terabithia', 'Katherine Paterson', 'Available'),
(20, 'Hatchet', 'Gary Paulsen', 'Available'),
(21, 'Holes', 'Louis Sachar', 'Available'),
(22, 'The Giver', 'Lois Lowry', 'Available'),
(23, 'Coraline', 'Neil Gaiman', 'Available'),
(24, 'Skellig', 'David Almond', 'Available'),
(25, 'The Witches', 'Roald Dahl', 'Available'),
(26, 'Private Peaceful', 'Michael Morpurgo', 'Available'),
(27, 'Mr Stink', 'David Walliams', 'Available'),
(28, 'Gangsta Granny', 'David Walliams', 'Available'),
(29, 'Northern Lights', 'Philip Pullman', 'Loaned'),
(30, 'Clockwork', 'Philip Pullman', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `LoginID` int(11) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Email` varchar(60) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Role` enum('Admin','Teacher','Pupil','Parent') NOT NULL,
  `TeacherID` int(11) DEFAULT NULL,
  `PupilID` int(11) DEFAULT NULL,
  `ParentID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`LoginID`, `Password`, `Email`, `Username`, `Role`, `TeacherID`, `PupilID`, `ParentID`) VALUES
(1, '$2y$10$adminhashstring', 'admin1@school.com', 'admin1', 'Admin', NULL, NULL, NULL),
(2, '$2y$10$adminhashstring', 'admin2@school.com', 'admin2', 'Admin', NULL, NULL, NULL),
(3, '$2y$10$adminhashstring', 'admin3@school.com', 'admin3', 'Admin', NULL, NULL, NULL),
(4, '$2y$10$adminhashstring', 'admin4@school.com', 'admin4', 'Admin', NULL, NULL, NULL),
(5, '$2y$10$teacherhashstring', 'alice.johnson@school.com', 't_alice', 'Teacher', 1, NULL, NULL),
(6, '$2y$10$teacherhashstring', 'mark.taylor@school.com', 't_mark', 'Teacher', 2, NULL, NULL),
(7, '$2y$10$teacherhashstring', 'rachel.williams@school.com', 't_rachel', 'Teacher', 3, NULL, NULL),
(8, '$2y$10$teacherhashstring', 'thomas.davies@school.com', 't_thomas', 'Teacher', 4, NULL, NULL),
(9, '$2y$10$teacherhashstring', 'emily.moore@school.com', 't_emily', 'Teacher', 5, NULL, NULL),
(10, '$2y$10$teacherhashstring', 'peter.white@school.com', 't_peter', 'Teacher', 6, NULL, NULL),
(11, '$2y$10$teacherhashstring', 'laura.martin@school.com', 't_laura', 'Teacher', 7, NULL, NULL),
(12, '$2y$10$teacherhashstring', 'james.thompson@school.com', 't_james', 'Teacher', 8, NULL, NULL),
(13, '$2y$10$teacherhashstring', 'olivia.robinson@school.com', 't_olivia', 'Teacher', 9, NULL, NULL),
(14, '$2y$10$teacherhashstring', 'robert.clark@school.com', 't_robert', 'Teacher', 10, NULL, NULL),
(15, '$2y$10$teacherhashstring', 'grace.edwards@school.com', 't_grace', 'Teacher', 11, NULL, NULL),
(16, '$2y$10$teacherhashstring', 'ethan.hughes@school.com', 't_ethan', 'Teacher', 12, NULL, NULL),
(17, '$2y$10$teacherhashstring', 'chloe.bennett@school.com', 't_chloe', 'Teacher', 13, NULL, NULL),
(18, '$2y$10$teacherhashstring', 'nathan.foster@school.com', 't_nathan', 'Teacher', 14, NULL, NULL),
(19, '$2y$10$teacherhashstring', 'zoe.graham@school.com', 't_zoe', 'Teacher', 15, NULL, NULL),
(20, '$2y$10$teacherhashstring', 'lewis.murray@school.com', 't_lewis', 'Teacher', 16, NULL, NULL),
(21, '$2y$10$teacherhashstring', 'holly.spencer@school.com', 't_holly', 'Teacher', 17, NULL, NULL),
(22, '$2y$10$teacherhashstring', 'jordan.reed@school.com', 't_jordan', 'Teacher', 18, NULL, NULL),
(23, '$2y$10$teacherhashstring', 'ella.harper@school.com', 't_ella', 'Teacher', 19, NULL, NULL),
(24, '$2y$10$teacherhashstring', 'callum.brooks@school.com', 't_callum', 'Teacher', 20, NULL, NULL),
(25, '$2y$10$teacherhashstring', 'priya.khan@school.com', 't_priya', 'Teacher', 21, NULL, NULL),
(26, '$2y$10$teacherhashstring', 'adeel.malik@school.com', 't_adeel', 'Teacher', 22, NULL, NULL),
(27, '$2y$10$pupilhashstring', 'emily.smith@school.com', 'p_emily', 'Pupil', NULL, 1, NULL),
(28, '$2y$10$pupilhashstring', 'daniel.brown@school.com', 'p_daniel', 'Pupil', NULL, 2, NULL),
(29, '$2y$10$pupilhashstring', 'sofia.jones@school.com', 'p_sofia', 'Pupil', NULL, 3, NULL),
(30, '$2y$10$pupilhashstring', 'jacob.taylor@school.com', 'p_jacob', 'Pupil', NULL, 4, NULL),
(31, '$2y$10$pupilhashstring', 'olivia.wilson@school.com', 'p_olivia', 'Pupil', NULL, 5, NULL),
(32, '$2y$10$pupilhashstring', 'noah.evans@school.com', 'p_noah', 'Pupil', NULL, 6, NULL),
(33, '$2y$10$pupilhashstring', 'isla.thomas@school.com', 'p_isla', 'Pupil', NULL, 7, NULL),
(34, '$2y$10$pupilhashstring', 'leo.roberts@school.com', 'p_leo', 'Pupil', NULL, 8, NULL),
(35, '$2y$10$pupilhashstring', 'ava.harris@school.com', 'p_ava', 'Pupil', NULL, 9, NULL),
(36, '$2y$10$pupilhashstring', 'mason.clark@school.com', 'p_mason', 'Pupil', NULL, 10, NULL),
(37, '$2y$10$pupilhashstring', 'ella.lewis@school.com', 'p_ella', 'Pupil', NULL, 11, NULL),
(38, '$2y$10$pupilhashstring', 'harry.walker@school.com', 'p_harry', 'Pupil', NULL, 12, NULL),
(39, '$2y$10$pupilhashstring', 'grace.hall@school.com', 'p_grace', 'Pupil', NULL, 13, NULL),
(40, '$2y$10$pupilhashstring', 'arthur.allen@school.com', 'p_arthur', 'Pupil', NULL, 14, NULL),
(41, '$2y$10$pupilhashstring', 'poppy.young@school.com', 'p_poppy', 'Pupil', NULL, 15, NULL),
(42, '$2y$10$pupilhashstring', 'freddie.king@school.com', 'p_freddie', 'Pupil', NULL, 16, NULL),
(43, '$2y$10$pupilhashstring', 'mia.scott@school.com', 'p_mia', 'Pupil', NULL, 17, NULL),
(44, '$2y$10$pupilhashstring', 'oscar.green@school.com', 'p_oscar', 'Pupil', NULL, 18, NULL),
(45, '$2y$10$pupilhashstring', 'evie.baker@school.com', 'p_evie', 'Pupil', NULL, 19, NULL),
(46, '$2y$10$pupilhashstring', 'theo.adams@school.com', 'p_theo', 'Pupil', NULL, 20, NULL),
(47, '$2y$10$pupilhashstring', 'riley.turner@school.com', 'p_riley', 'Pupil', NULL, 21, NULL),
(48, '$2y$10$pupilhashstring', 'zara.morris@school.com', 'p_zara', 'Pupil', NULL, 22, NULL),
(49, '$2y$10$pupilhashstring', 'jude.ward@school.com', 'p_jude', 'Pupil', NULL, 23, NULL),
(50, '$2y$10$pupilhashstring', 'hallie.price@school.com', 'p_hallie', 'Pupil', NULL, 24, NULL),
(51, '$2y$10$pupilhashstring', 'toby.shaw@school.com', 'p_toby', 'Pupil', NULL, 25, NULL),
(52, '$2y$10$pupilhashstring', 'bonnie.miller@school.com', 'p_bonnie', 'Pupil', NULL, 26, NULL),
(53, '$2y$10$pupilhashstring', 'leon.perry@school.com', 'p_leon', 'Pupil', NULL, 27, NULL),
(54, '$2y$10$pupilhashstring', 'nina.arnold@school.com', 'p_nina', 'Pupil', NULL, 28, NULL),
(55, '$2y$10$pupilhashstring', 'eli.chapman@school.com', 'p_eli', 'Pupil', NULL, 29, NULL),
(56, '$2y$10$pupilhashstring', 'aisha.ryan@school.com', 'p_aisha', 'Pupil', NULL, 30, NULL),
(57, '$2y$10$parenthashstring', 'john.smith@sample.com', 'parent1', 'Parent', NULL, NULL, 1),
(58, '$2y$10$parenthashstring', 'sarah.brown@sample.com', 'parent2', 'Parent', NULL, NULL, 2),
(59, '$2y$10$parenthashstring', 'michael.jones@sample.com', 'parent3', 'Parent', NULL, NULL, 3),
(60, '$2y$10$parenthashstring', 'emma.taylor@sample.com', 'parent4', 'Parent', NULL, NULL, 4),
(61, '$2y$10$parenthashstring', 'david.wilson@sample.com', 'parent5', 'Parent', NULL, NULL, 5),
(62, '$2y$10$parenthashstring', 'laura.evans@sample.com', 'parent6', 'Parent', NULL, NULL, 6),
(63, '$2y$10$parenthashstring', 'james.thomas@sample.com', 'parent7', 'Parent', NULL, NULL, 7),
(64, '$2y$10$parenthashstring', 'olivia.roberts@sample.com', 'parent8', 'Parent', NULL, NULL, 8),
(65, '$2y$10$parenthashstring', 'robert.harris@sample.com', 'parent9', 'Parent', NULL, NULL, 9),
(66, '$2y$10$parenthashstring', 'sophia.clark@sample.com', 'parent10', 'Parent', NULL, NULL, 10),
(67, '$2y$10$parenthashstring', 'daniel.lewis@sample.com', 'parent11', 'Parent', NULL, NULL, 11),
(68, '$2y$10$parenthashstring', 'mia.walker@sample.com', 'parent12', 'Parent', NULL, NULL, 12),
(69, 'admin123', 'admin_test@school.com', 'admin_test', 'Admin', NULL, NULL, NULL),
(70, 'teach123', 'teacher_test@school.com', 'teacher_test', 'Teacher', 1, NULL, NULL),
(71, 'pupil123', 'pupil_test@school.com', 'pupil_test', 'Pupil', NULL, 1, NULL),
(72, 'parent123', 'parent_test@school.com', 'parent_test', 'Parent', NULL, NULL, 1),
(81, '$2y$10$gQQkYcYw6hYQHhkXKfFZ6uFZpYvWvFZpYvWvFZpYvWvFZpYvWvFZ', 'admin_faseel@test.com', 'admin_faseel', 'Admin', NULL, NULL, NULL),
(82, '$2y$10$gQQkYcYw6hYQHhkXKfFZ6uFZpYvWvFZpYvWvFZpYvWvFZpYvWvFZ', 'teacher_faseel@test.com', 'teacher_faseel', 'Teacher', NULL, NULL, NULL),
(83, '$2y$10$gQQkYcYw6hYQHhkXKfFZ6uFZpYvWvFZpYvWvFZpYvWvFZpYvWvFZ', 'pupil_faseel@test.com', 'pupil_faseel', 'Pupil', NULL, NULL, NULL),
(84, '$2y$10$gQQkYcYw6hYQHhkXKfFZ6uFZpYvWvFZpYvWvFZpYvWvFZpYvWvFZ', 'parent_faseel@test.com', 'parent_faseel', 'Parent', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `ParentID` int(11) NOT NULL,
  `FirstName` varchar(30) NOT NULL,
  `LastName` varchar(30) NOT NULL,
  `Email` varchar(60) NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `City` varchar(40) NOT NULL,
  `Postcode` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`ParentID`, `FirstName`, `LastName`, `Email`, `Phone`, `Address`, `City`, `Postcode`) VALUES
(1, 'John', 'Smith', 'john.smith@sample.com', '07123450001', '12 Oak Street', 'Rochdale', 'OL11 1AB'),
(2, 'Sarah', 'Brown', 'sarah.brown@sample.com', '07123450002', '34 Pine Road', 'Rochdale', 'OL11 2CD'),
(3, 'Michael', 'Jones', 'michael.jones@sample.com', '07123450003', '56 Birch Lane', 'Rochdale', 'OL11 3EF'),
(4, 'Emma', 'Taylor', 'emma.taylor@sample.com', '07123450004', '78 Cedar Avenue', 'Rochdale', 'OL11 4GH'),
(5, 'David', 'Wilson', 'david.wilson@sample.com', '07123450005', '90 Willow Road', 'Rochdale', 'OL11 5IJ'),
(6, 'Laura', 'Evans', 'laura.evans@sample.com', '07123450006', '23 Ash Street', 'Rochdale', 'OL11 6KL'),
(7, 'James', 'Thomas', 'james.thomas@sample.com', '07123450007', '45 Beech Drive', 'Rochdale', 'OL11 7MN'),
(8, 'Olivia', 'Roberts', 'olivia.roberts@sample.com', '07123450008', '67 Spruce Court', 'Rochdale', 'OL11 8OP'),
(9, 'Robert', 'Harris', 'robert.harris@sample.com', '07123450009', '89 Fir Street', 'Rochdale', 'OL11 9QR'),
(10, 'Sophia', 'Clark', 'sophia.clark@sample.com', '07123450010', '101 Poplar Road', 'Rochdale', 'OL11 0ST'),
(11, 'Daniel', 'Lewis', 'daniel.lewis@sample.com', '07123450011', '112 Chestnut Street', 'Rochdale', 'OL11 1UV'),
(12, 'Mia', 'Walker', 'mia.walker@sample.com', '07123450012', '134 Alder Road', 'Rochdale', 'OL11 2WX'),
(13, 'Matthew', 'Hall', 'matthew.hall@sample.com', '07123450013', '156 Cypress Lane', 'Rochdale', 'OL11 3YZ'),
(14, 'Isabella', 'Allen', 'isabella.allen@sample.com', '07123450014', '178 Magnolia Court', 'Rochdale', 'OL11 4AA'),
(15, 'Joseph', 'Young', 'joseph.young@sample.com', '07123450015', '190 Palm Street', 'Rochdale', 'OL11 5BB'),
(16, 'Charlotte', 'King', 'charlotte.king@sample.com', '07123450016', '212 Olive Road', 'Rochdale', 'OL11 6CC'),
(17, 'Henry', 'Scott', 'henry.scott@sample.com', '07123450017', '234 Maple Street', 'Rochdale', 'OL11 7DD'),
(18, 'Amelia', 'Green', 'amelia.green@sample.com', '07123450018', '256 Elm Road', 'Rochdale', 'OL11 8EE'),
(19, 'William', 'Baker', 'william.baker@sample.com', '07123450019', '278 Oak Court', 'Rochdale', 'OL11 9FF'),
(20, 'Evelyn', 'Adams', 'evelyn.adams@sample.com', '07123450020', '300 Pine Street', 'Rochdale', 'OL11 0GG'),
(21, 'Noah', 'Turner', 'noah.turner@sample.com', '07123450021', '15 Rowan Close', 'Rochdale', 'OL12 1AA'),
(22, 'Grace', 'Morris', 'grace.morris@sample.com', '07123450022', '27 Hawthorn Way', 'Rochdale', 'OL12 2BB'),
(23, 'Liam', 'Ward', 'liam.ward@sample.com', '07123450023', '39 Sycamore View', 'Rochdale', 'OL12 3CC'),
(24, 'Ava', 'Price', 'ava.price@sample.com', '07123450024', '52 Juniper Walk', 'Rochdale', 'OL12 4DD');

-- --------------------------------------------------------

--
-- Table structure for table `pupils`
--

CREATE TABLE `pupils` (
  `PupilID` int(11) NOT NULL,
  `FirstName` varchar(30) NOT NULL,
  `LastName` varchar(30) NOT NULL,
  `DOB` date NOT NULL,
  `Address` varchar(100) NOT NULL,
  `City` varchar(40) NOT NULL,
  `Postcode` varchar(8) NOT NULL,
  `MedicalInfo` varchar(150) DEFAULT NULL,
  `ClassID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pupils`
--

INSERT INTO `pupils` (`PupilID`, `FirstName`, `LastName`, `DOB`, `Address`, `City`, `Postcode`, `MedicalInfo`, `ClassID`) VALUES
(1, 'Emily', 'Smith', '2017-03-12', '12 Oak Street', 'Rochdale', 'OL11 1AB', 'Asthma', 1),
(2, 'Daniel', 'Brown', '2016-07-25', '34 Pine Road', 'Rochdale', 'OL11 2CD', 'None', 2),
(3, 'Sofia', 'Jones', '2015-05-19', '56 Birch Lane', 'Rochdale', 'OL11 3EF', 'Peanut allergy', 3),
(4, 'Jacob', 'Taylor', '2014-11-02', '78 Cedar Avenue', 'Rochdale', 'OL11 4GH', 'None', 4),
(5, 'Olivia', 'Wilson', '2013-09-14', '90 Willow Road', 'Rochdale', 'OL11 5IJ', 'Eczema', 5),
(6, 'Noah', 'Evans', '2017-01-07', '23 Ash Street', 'Rochdale', 'OL11 6KL', 'None', 1),
(7, 'Isla', 'Thomas', '2016-12-22', '45 Beech Drive', 'Rochdale', 'OL11 7MN', 'Asthma', 2),
(8, 'Leo', 'Roberts', '2015-08-30', '67 Spruce Court', 'Rochdale', 'OL11 8OP', 'None', 3),
(9, 'Ava', 'Harris', '2014-04-11', '89 Fir Street', 'Rochdale', 'OL11 9QR', 'None', 4),
(10, 'Mason', 'Clark', '2013-06-08', '101 Poplar Road', 'Rochdale', 'OL11 0ST', 'Dairy sensitivity', 5),
(11, 'Ella', 'Lewis', '2017-10-03', '112 Chestnut Street', 'Rochdale', 'OL11 1UV', 'None', 1),
(12, 'Harry', 'Walker', '2016-02-17', '134 Alder Road', 'Rochdale', 'OL11 2WX', 'None', 2),
(13, 'Grace', 'Hall', '2015-07-09', '156 Cypress Lane', 'Rochdale', 'OL11 3YZ', 'None', 3),
(14, 'Arthur', 'Allen', '2014-03-21', '178 Magnolia Court', 'Rochdale', 'OL11 4AA', 'Gluten intolerance', 4),
(15, 'Poppy', 'Young', '2013-12-28', '190 Palm Street', 'Rochdale', 'OL11 5BB', 'None', 5),
(16, 'Freddie', 'King', '2017-05-15', '212 Olive Road', 'Rochdale', 'OL11 6CC', 'None', 1),
(17, 'Mia', 'Scott', '2016-09-07', '234 Maple Street', 'Rochdale', 'OL11 7DD', 'None', 2),
(18, 'Oscar', 'Green', '2015-01-25', '256 Elm Road', 'Rochdale', 'OL11 8EE', 'Shellfish allergy', 3),
(19, 'Evie', 'Baker', '2014-06-13', '278 Oak Court', 'Rochdale', 'OL11 9FF', 'None', 4),
(20, 'Theo', 'Adams', '2013-08-20', '300 Pine Street', 'Rochdale', 'OL11 0GG', 'None', 5),
(21, 'Riley', 'Turner', '2017-04-02', '15 Rowan Close', 'Rochdale', 'OL12 1AA', 'None', 1),
(22, 'Zara', 'Morris', '2016-01-19', '27 Hawthorn Way', 'Rochdale', 'OL12 2BB', 'Asthma', 2),
(23, 'Jude', 'Ward', '2015-10-27', '39 Sycamore View', 'Rochdale', 'OL12 3CC', 'None', 3),
(24, 'Hallie', 'Price', '2014-02-05', '52 Juniper Walk', 'Rochdale', 'OL12 4DD', 'None', 4),
(25, 'Toby', 'Shaw', '2013-03-16', '61 Willowbank', 'Rochdale', 'OL12 5EE', 'None', 5),
(26, 'Bonnie', 'Miller', '2015-09-01', '7 Meadow Rise', 'Rochdale', 'OL12 6FF', 'None', 6),
(27, 'Leon', 'Perry', '2014-10-10', '9 Farm Close', 'Rochdale', 'OL12 7GG', 'None', 6),
(28, 'Nina', 'Arnold', '2013-01-29', '3 Ridge Lane', 'Rochdale', 'OL12 8HH', 'None', 7),
(29, 'Eli', 'Chapman', '2012-12-04', '2 Moorfield', 'Rochdale', 'OL12 9II', 'None', 7),
(30, 'Aisha', 'Ryan', '2012-07-22', '8 Brookside', 'Rochdale', 'OL12 0JJ', 'None', 7);

-- --------------------------------------------------------

--
-- Table structure for table `pupilsparents`
--

CREATE TABLE `pupilsparents` (
  `PupilID` int(11) NOT NULL,
  `ParentID` int(11) NOT NULL,
  `RelationshipType` enum('Mother','Father','Guardian','Other') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pupilsparents`
--

INSERT INTO `pupilsparents` (`PupilID`, `ParentID`, `RelationshipType`) VALUES
(1, 1, 'Mother'),
(1, 2, 'Father'),
(2, 3, 'Mother'),
(2, 4, 'Father'),
(3, 5, 'Mother'),
(3, 6, 'Father'),
(4, 7, 'Mother'),
(4, 8, 'Father'),
(5, 9, 'Mother'),
(5, 10, 'Father'),
(6, 11, 'Mother'),
(6, 12, 'Father'),
(7, 13, 'Mother'),
(7, 14, 'Father'),
(8, 15, 'Mother'),
(8, 16, 'Father'),
(9, 17, 'Mother'),
(9, 18, 'Father'),
(10, 19, 'Mother'),
(10, 20, 'Father'),
(11, 21, 'Mother'),
(11, 22, 'Father'),
(12, 23, 'Mother'),
(12, 24, 'Father'),
(13, 1, 'Guardian'),
(13, 2, 'Guardian'),
(14, 3, 'Mother'),
(14, 4, 'Father'),
(15, 5, 'Mother'),
(15, 6, 'Father'),
(16, 7, 'Mother'),
(16, 8, 'Father'),
(17, 9, 'Mother'),
(17, 10, 'Father'),
(18, 11, 'Mother'),
(18, 12, 'Father'),
(19, 13, 'Mother'),
(19, 14, 'Father'),
(20, 15, 'Mother'),
(20, 16, 'Father'),
(21, 17, 'Mother'),
(21, 18, 'Father'),
(22, 19, 'Mother'),
(22, 20, 'Father'),
(23, 21, 'Mother'),
(23, 22, 'Father'),
(24, 23, 'Mother'),
(24, 24, 'Father'),
(25, 19, 'Guardian'),
(25, 20, 'Guardian'),
(26, 21, 'Guardian'),
(26, 22, 'Guardian'),
(27, 23, 'Guardian'),
(27, 24, 'Guardian'),
(28, 1, 'Guardian'),
(28, 2, 'Guardian'),
(29, 3, 'Guardian'),
(29, 4, 'Guardian'),
(30, 5, 'Guardian'),
(30, 6, 'Guardian');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `TeacherID` int(11) NOT NULL,
  `FirstName` varchar(30) NOT NULL,
  `LastName` varchar(30) NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `City` varchar(40) NOT NULL,
  `Postcode` varchar(8) NOT NULL,
  `AnnualSalary` decimal(10,2) NOT NULL CHECK (`AnnualSalary` > 0),
  `BackgroundCheck` tinyint(1) NOT NULL,
  `HireDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`TeacherID`, `FirstName`, `LastName`, `Phone`, `Address`, `City`, `Postcode`, `AnnualSalary`, `BackgroundCheck`, `HireDate`) VALUES
(1, 'Alice', 'Johnson', '07111110001', '45 Elm Street', 'Rochdale', 'OL11 3EF', 32000.00, 1, '2018-09-01'),
(2, 'Mark', 'Taylor', '07111110002', '67 Maple Avenue', 'Rochdale', 'OL11 4GH', 35000.00, 1, '2019-01-15'),
(3, 'Rachel', 'Williams', '07111110003', '89 Oak Road', 'Rochdale', 'OL11 5IJ', 34000.00, 1, '2020-03-10'),
(4, 'Thomas', 'Davies', '07111110004', '12 Pine Street', 'Rochdale', 'OL11 6KL', 36000.00, 1, '2017-07-20'),
(5, 'Emily', 'Moore', '07111110005', '34 Cedar Avenue', 'Rochdale', 'OL11 7MN', 33000.00, 1, '2016-05-05'),
(6, 'Peter', 'White', '07111110006', '56 Birch Lane', 'Rochdale', 'OL11 8OP', 37000.00, 1, '2015-11-11'),
(7, 'Laura', 'Martin', '07111110007', '78 Willow Road', 'Rochdale', 'OL11 9QR', 32500.00, 1, '2014-02-02'),
(8, 'James', 'Thompson', '07111110008', '90 Spruce Court', 'Rochdale', 'OL11 0ST', 35500.00, 1, '2013-08-08'),
(9, 'Olivia', 'Robinson', '07111110009', '23 Fir Street', 'Rochdale', 'OL11 1UV', 34500.00, 1, '2012-12-12'),
(10, 'Robert', 'Clark', '07111110010', '45 Poplar Road', 'Rochdale', 'OL11 2WX', 36500.00, 1, '2011-04-04'),
(11, 'Grace', 'Edwards', '07111110011', '18 Larch Grove', 'Rochdale', 'OL12 1AB', 33000.00, 1, '2021-01-03'),
(12, 'Ethan', 'Hughes', '07111110012', '22 Aspen Close', 'Rochdale', 'OL12 2BC', 34750.00, 1, '2022-06-10'),
(13, 'Chloe', 'Bennett', '07111110013', '31 Willowbank', 'Rochdale', 'OL12 3CD', 35800.00, 1, '2010-09-09'),
(14, 'Nathan', 'Foster', '07111110014', '44 Mill Lane', 'Rochdale', 'OL12 4DE', 37200.00, 1, '2009-11-20'),
(15, 'Zoe', 'Graham', '07111110015', '12 Brook Street', 'Rochdale', 'OL12 5EF', 31900.00, 1, '2018-04-14'),
(16, 'Lewis', 'Murray', '07111110016', '27 Station Road', 'Rochdale', 'OL12 6FG', 36500.00, 1, '2017-03-22'),
(17, 'Holly', 'Spencer', '07111110017', '6 Orchard Way', 'Rochdale', 'OL12 7GH', 33300.00, 1, '2016-01-29'),
(18, 'Jordan', 'Reed', '07111110018', '9 Moorland View', 'Rochdale', 'OL12 8HI', 34900.00, 1, '2015-07-07'),
(19, 'Ella', 'Harper', '07111110019', '3 Park Terrace', 'Rochdale', 'OL12 9JK', 36250.00, 1, '2014-12-01'),
(20, 'Callum', 'Brooks', '07111110020', '11 Field Close', 'Rochdale', 'OL12 0LM', 35500.00, 1, '2013-05-18'),
(21, 'Priya', 'Khan', '07111110021', '10 Canal Street', 'Rochdale', 'OL12 1CD', 34500.00, 1, '2021-09-01'),
(22, 'Adeel', 'Malik', '07111110022', '8 Mill View', 'Rochdale', 'OL12 2DE', 35200.00, 1, '2022-02-15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`AttendanceID`),
  ADD KEY `PupilID` (`PupilID`);

--
-- Indexes for table `bookloans`
--
ALTER TABLE `bookloans`
  ADD PRIMARY KEY (`LoanID`),
  ADD KEY `BookID` (`BookID`),
  ADD KEY `PupilID` (`PupilID`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`ClassID`),
  ADD KEY `TeacherID` (`TeacherID`);

--
-- Indexes for table `dinnermoney`
--
ALTER TABLE `dinnermoney`
  ADD PRIMARY KEY (`PaymentID`),
  ADD KEY `PupilID` (`PupilID`);

--
-- Indexes for table `librarybooks`
--
ALTER TABLE `librarybooks`
  ADD PRIMARY KEY (`BooksID`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`LoginID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD KEY `TeacherID` (`TeacherID`),
  ADD KEY `PupilID` (`PupilID`),
  ADD KEY `ParentID` (`ParentID`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`ParentID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Phone` (`Phone`);

--
-- Indexes for table `pupils`
--
ALTER TABLE `pupils`
  ADD PRIMARY KEY (`PupilID`),
  ADD KEY `ClassID` (`ClassID`);

--
-- Indexes for table `pupilsparents`
--
ALTER TABLE `pupilsparents`
  ADD PRIMARY KEY (`PupilID`,`ParentID`),
  ADD KEY `ParentID` (`ParentID`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`TeacherID`),
  ADD UNIQUE KEY `Phone` (`Phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `AttendanceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `bookloans`
--
ALTER TABLE `bookloans`
  MODIFY `LoanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `ClassID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `dinnermoney`
--
ALTER TABLE `dinnermoney`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `librarybooks`
--
ALTER TABLE `librarybooks`
  MODIFY `BooksID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `LoginID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `ParentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `pupils`
--
ALTER TABLE `pupils`
  MODIFY `PupilID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `TeacherID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`PupilID`) REFERENCES `pupils` (`PupilID`);

--
-- Constraints for table `bookloans`
--
ALTER TABLE `bookloans`
  ADD CONSTRAINT `bookloans_ibfk_1` FOREIGN KEY (`BookID`) REFERENCES `librarybooks` (`BooksID`),
  ADD CONSTRAINT `bookloans_ibfk_2` FOREIGN KEY (`PupilID`) REFERENCES `pupils` (`PupilID`);

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`TeacherID`) REFERENCES `teachers` (`TeacherID`);

--
-- Constraints for table `dinnermoney`
--
ALTER TABLE `dinnermoney`
  ADD CONSTRAINT `dinnermoney_ibfk_1` FOREIGN KEY (`PupilID`) REFERENCES `pupils` (`PupilID`);

--
-- Constraints for table `login`
--
ALTER TABLE `login`
  ADD CONSTRAINT `login_ibfk_1` FOREIGN KEY (`TeacherID`) REFERENCES `teachers` (`TeacherID`),
  ADD CONSTRAINT `login_ibfk_2` FOREIGN KEY (`PupilID`) REFERENCES `pupils` (`PupilID`),
  ADD CONSTRAINT `login_ibfk_3` FOREIGN KEY (`ParentID`) REFERENCES `parents` (`ParentID`);

--
-- Constraints for table `pupils`
--
ALTER TABLE `pupils`
  ADD CONSTRAINT `pupils_ibfk_1` FOREIGN KEY (`ClassID`) REFERENCES `classes` (`ClassID`);

--
-- Constraints for table `pupilsparents`
--
ALTER TABLE `pupilsparents`
  ADD CONSTRAINT `pupilsparents_ibfk_1` FOREIGN KEY (`PupilID`) REFERENCES `pupils` (`PupilID`),
  ADD CONSTRAINT `pupilsparents_ibfk_2` FOREIGN KEY (`ParentID`) REFERENCES `parents` (`ParentID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
