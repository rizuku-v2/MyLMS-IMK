-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2026 at 06:59 PM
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
-- Database: `mylms`
--

-- --------------------------------------------------------

--
-- Table structure for table `auth_sessions`
--

CREATE TABLE `auth_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `remember` tinyint(1) NOT NULL DEFAULT 0,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dosen_profiles`
--

CREATE TABLE `dosen_profiles` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nidn` varchar(20) NOT NULL,
  `gelar_depan` varchar(30) DEFAULT NULL,
  `gelar_belakang` varchar(30) DEFAULT NULL,
  `bidang_keahlian` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dosen_profiles`
--

INSERT INTO `dosen_profiles` (`user_id`, `nidn`, `gelar_depan`, `gelar_belakang`, `bidang_keahlian`) VALUES
(2, '0312018901', NULL, 'M.Kom', 'Interaksi Manusia dan Komputer'),
(3, '0322017502', NULL, 'M.T', 'Rekayasa Perangkat Lunak'),
(6, '0330018503', 'Dr.', 'M.Kom', 'Kecerdasan Buatan'),
(7, '0415019002', NULL, 'M.T', 'Jaringan Komputer'),
(8, '0408018704', NULL, 'M.Kom', 'Rekayasa Web dan Basis Data'),
(9, '0421019105', NULL, 'M.Cs', 'Keamanan Sistem Informasi');

-- --------------------------------------------------------

--
-- Table structure for table `forum_balasan`
--

CREATE TABLE `forum_balasan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `topik_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED NOT NULL,
  `isi` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forum_balasan`
--

INSERT INTO `forum_balasan` (`id`, `topik_id`, `parent_id`, `dibuat_oleh`, `isi`, `created_at`) VALUES
(1, 1, NULL, 10, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(2, 1, NULL, 15, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(3, 2, NULL, 4, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(4, 2, NULL, 10, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(5, 3, NULL, 5, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(6, 3, NULL, 11, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(7, 4, NULL, 13, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(8, 4, NULL, 17, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(9, 5, NULL, 14, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(10, 5, NULL, 4, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(11, 6, NULL, 17, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(12, 6, NULL, 10, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(13, 7, NULL, 15, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(14, 7, NULL, 13, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(15, 8, NULL, 13, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00'),
(16, 8, NULL, 15, 'Menurut saya materi ini menarik, terutama bagian penerapannya.', '2026-06-11 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `forum_topik`
--

CREATE TABLE `forum_topik` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `pertemuan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(200) DEFAULT NULL,
  `isi` text NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forum_topik`
--

INSERT INTO `forum_topik` (`id`, `kelas_id`, `pertemuan_id`, `dibuat_oleh`, `judul`, `isi`, `kategori`, `is_locked`, `created_at`) VALUES
(1, 1, 2, 2, 'Diskusi Materi Interaksi Manusia dan Komputer (R6A)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(2, 2, 7, 8, 'Diskusi Materi Pemrograman Web Lanjut (R6A)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(3, 3, 12, 6, 'Diskusi Materi Kecerdasan Buatan (R6A)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(4, 4, 17, 7, 'Diskusi Materi Jaringan Komputer Lanjut (R6A)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(5, 5, 22, 3, 'Diskusi Materi Rekayasa Perangkat Lunak (R6A)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(6, 6, 27, 8, 'Diskusi Materi Basis Data Terdistribusi (R6A)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(7, 7, 32, 9, 'Diskusi Materi Keamanan Sistem Informasi (R6A)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(8, 8, 37, 9, 'Diskusi Materi Metodologi Penelitian (R6A)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(9, 9, 42, 2, 'Diskusi Materi Interaksi Manusia dan Komputer (R6B)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(10, 10, 47, 8, 'Diskusi Materi Pemrograman Web Lanjut (R6B)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(11, 11, 52, 6, 'Diskusi Materi Kecerdasan Buatan (R6B)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(12, 12, 57, 7, 'Diskusi Materi Jaringan Komputer Lanjut (R6B)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(13, 13, 62, 3, 'Diskusi Materi Rekayasa Perangkat Lunak (R6B)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(14, 14, 67, 9, 'Diskusi Materi Basis Data Terdistribusi (R6B)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(15, 15, 72, 9, 'Diskusi Materi Keamanan Sistem Informasi (R6B)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00'),
(16, 16, 77, 6, 'Diskusi Materi Metodologi Penelitian (R6B)', 'Silakan diskusikan materi minggu ini di sini.', 'diskusi', 0, '2026-06-10 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mata_kuliah_id` bigint(20) UNSIGNED NOT NULL,
  `dosen_id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(50) DEFAULT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `semester` enum('ganjil','genap') NOT NULL,
  `ruang` varchar(50) DEFAULT NULL,
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `mata_kuliah_id`, `dosen_id`, `nama_kelas`, `tahun_ajaran`, `semester`, `ruang`, `hari`, `jam_mulai`, `jam_selesai`, `created_at`) VALUES
(1, 1, 2, 'R6A', '2025/2026', 'genap', 'Lab Multimedia 2', 'senin', '08:00:00', '10:30:00', '2026-01-12 09:00:00'),
(2, 2, 8, 'R6A', '2025/2026', 'genap', 'Lab RPL 1', 'senin', '13:00:00', '15:30:00', '2026-01-12 09:00:00'),
(3, 3, 6, 'R6A', '2025/2026', 'genap', 'Ruang 6.2', 'selasa', '08:00:00', '10:30:00', '2026-01-12 09:00:00'),
(4, 4, 7, 'R6A', '2025/2026', 'genap', 'Lab Jaringan', 'selasa', '13:00:00', '15:30:00', '2026-01-12 09:00:00'),
(5, 5, 3, 'R6A', '2025/2026', 'genap', 'Ruang 6.3', 'rabu', '08:00:00', '10:30:00', '2026-01-12 09:00:00'),
(6, 6, 8, 'R6A', '2025/2026', 'genap', 'Lab Basis Data', 'rabu', '13:00:00', '15:30:00', '2026-01-12 09:00:00'),
(7, 7, 9, 'R6A', '2025/2026', 'genap', 'Ruang 6.4', 'kamis', '08:00:00', '10:30:00', '2026-01-12 09:00:00'),
(8, 8, 9, 'R6A', '2025/2026', 'genap', 'Ruang 6.5', 'jumat', '08:00:00', '09:40:00', '2026-01-12 09:00:00'),
(9, 1, 2, 'R6B', '2025/2026', 'genap', 'Lab Multimedia 2', 'senin', '13:00:00', '15:30:00', '2026-01-12 09:00:00'),
(10, 2, 8, 'R6B', '2025/2026', 'genap', 'Lab RPL 1', 'selasa', '08:00:00', '10:30:00', '2026-01-12 09:00:00'),
(11, 3, 6, 'R6B', '2025/2026', 'genap', 'Ruang 6.2', 'selasa', '13:00:00', '15:30:00', '2026-01-12 09:00:00'),
(12, 4, 7, 'R6B', '2025/2026', 'genap', 'Lab Jaringan', 'rabu', '08:00:00', '10:30:00', '2026-01-12 09:00:00'),
(13, 5, 3, 'R6B', '2025/2026', 'genap', 'Ruang 6.3', 'rabu', '13:00:00', '15:30:00', '2026-01-12 09:00:00'),
(14, 6, 9, 'R6B', '2025/2026', 'genap', 'Lab Basis Data', 'kamis', '13:00:00', '15:30:00', '2026-01-12 09:00:00'),
(15, 7, 9, 'R6B', '2025/2026', 'genap', 'Ruang 6.4', 'jumat', '10:00:00', '11:40:00', '2026-01-12 09:00:00'),
(16, 8, 6, 'R6B', '2025/2026', 'genap', 'Ruang 6.5', 'kamis', '08:00:00', '09:40:00', '2026-01-12 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `kelas_mahasiswa`
--

CREATE TABLE `kelas_mahasiswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `mahasiswa_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('aktif','mengundurkan') NOT NULL DEFAULT 'aktif',
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas_mahasiswa`
--

INSERT INTO `kelas_mahasiswa` (`id`, `kelas_id`, `mahasiswa_id`, `status`, `enrolled_at`) VALUES
(1, 1, 4, 'aktif', '2026-01-15 09:00:00'),
(2, 1, 5, 'aktif', '2026-01-15 09:00:00'),
(3, 1, 10, 'aktif', '2026-01-15 09:00:00'),
(4, 1, 11, 'aktif', '2026-01-15 09:00:00'),
(5, 1, 12, 'aktif', '2026-01-15 09:00:00'),
(6, 1, 13, 'aktif', '2026-01-15 09:00:00'),
(7, 1, 14, 'aktif', '2026-01-15 09:00:00'),
(8, 1, 15, 'aktif', '2026-01-15 09:00:00'),
(9, 1, 16, 'aktif', '2026-01-15 09:00:00'),
(10, 1, 17, 'aktif', '2026-01-15 09:00:00'),
(11, 2, 4, 'aktif', '2026-01-15 09:00:00'),
(12, 2, 5, 'aktif', '2026-01-15 09:00:00'),
(13, 2, 10, 'aktif', '2026-01-15 09:00:00'),
(14, 2, 11, 'aktif', '2026-01-15 09:00:00'),
(15, 2, 12, 'aktif', '2026-01-15 09:00:00'),
(16, 2, 13, 'aktif', '2026-01-15 09:00:00'),
(17, 2, 14, 'aktif', '2026-01-15 09:00:00'),
(18, 2, 15, 'aktif', '2026-01-15 09:00:00'),
(19, 2, 16, 'aktif', '2026-01-15 09:00:00'),
(20, 2, 17, 'aktif', '2026-01-15 09:00:00'),
(21, 3, 4, 'aktif', '2026-01-15 09:00:00'),
(22, 3, 5, 'aktif', '2026-01-15 09:00:00'),
(23, 3, 10, 'aktif', '2026-01-15 09:00:00'),
(24, 3, 11, 'aktif', '2026-01-15 09:00:00'),
(25, 3, 12, 'aktif', '2026-01-15 09:00:00'),
(26, 3, 13, 'aktif', '2026-01-15 09:00:00'),
(27, 3, 14, 'aktif', '2026-01-15 09:00:00'),
(28, 3, 15, 'aktif', '2026-01-15 09:00:00'),
(29, 3, 16, 'aktif', '2026-01-15 09:00:00'),
(30, 3, 17, 'aktif', '2026-01-15 09:00:00'),
(31, 4, 4, 'aktif', '2026-01-15 09:00:00'),
(32, 4, 5, 'aktif', '2026-01-15 09:00:00'),
(33, 4, 10, 'aktif', '2026-01-15 09:00:00'),
(34, 4, 11, 'aktif', '2026-01-15 09:00:00'),
(35, 4, 12, 'aktif', '2026-01-15 09:00:00'),
(36, 4, 13, 'aktif', '2026-01-15 09:00:00'),
(37, 4, 14, 'aktif', '2026-01-15 09:00:00'),
(38, 4, 15, 'aktif', '2026-01-15 09:00:00'),
(39, 4, 16, 'aktif', '2026-01-15 09:00:00'),
(40, 4, 17, 'aktif', '2026-01-15 09:00:00'),
(41, 5, 4, 'aktif', '2026-01-15 09:00:00'),
(42, 5, 5, 'aktif', '2026-01-15 09:00:00'),
(43, 5, 10, 'aktif', '2026-01-15 09:00:00'),
(44, 5, 11, 'aktif', '2026-01-15 09:00:00'),
(45, 5, 12, 'aktif', '2026-01-15 09:00:00'),
(46, 5, 13, 'aktif', '2026-01-15 09:00:00'),
(47, 5, 14, 'aktif', '2026-01-15 09:00:00'),
(48, 5, 15, 'aktif', '2026-01-15 09:00:00'),
(49, 5, 16, 'aktif', '2026-01-15 09:00:00'),
(50, 5, 17, 'aktif', '2026-01-15 09:00:00'),
(51, 6, 4, 'aktif', '2026-01-15 09:00:00'),
(52, 6, 5, 'aktif', '2026-01-15 09:00:00'),
(53, 6, 10, 'aktif', '2026-01-15 09:00:00'),
(54, 6, 11, 'aktif', '2026-01-15 09:00:00'),
(55, 6, 12, 'aktif', '2026-01-15 09:00:00'),
(56, 6, 13, 'aktif', '2026-01-15 09:00:00'),
(57, 6, 14, 'aktif', '2026-01-15 09:00:00'),
(58, 6, 15, 'aktif', '2026-01-15 09:00:00'),
(59, 6, 16, 'aktif', '2026-01-15 09:00:00'),
(60, 6, 17, 'aktif', '2026-01-15 09:00:00'),
(61, 7, 4, 'aktif', '2026-01-15 09:00:00'),
(62, 7, 5, 'aktif', '2026-01-15 09:00:00'),
(63, 7, 10, 'aktif', '2026-01-15 09:00:00'),
(64, 7, 11, 'aktif', '2026-01-15 09:00:00'),
(65, 7, 12, 'aktif', '2026-01-15 09:00:00'),
(66, 7, 13, 'aktif', '2026-01-15 09:00:00'),
(67, 7, 14, 'aktif', '2026-01-15 09:00:00'),
(68, 7, 15, 'aktif', '2026-01-15 09:00:00'),
(69, 7, 16, 'aktif', '2026-01-15 09:00:00'),
(70, 7, 17, 'aktif', '2026-01-15 09:00:00'),
(71, 8, 4, 'aktif', '2026-01-15 09:00:00'),
(72, 8, 5, 'aktif', '2026-01-15 09:00:00'),
(73, 8, 10, 'aktif', '2026-01-15 09:00:00'),
(74, 8, 11, 'aktif', '2026-01-15 09:00:00'),
(75, 8, 12, 'aktif', '2026-01-15 09:00:00'),
(76, 8, 13, 'aktif', '2026-01-15 09:00:00'),
(77, 8, 14, 'aktif', '2026-01-15 09:00:00'),
(78, 8, 15, 'aktif', '2026-01-15 09:00:00'),
(79, 8, 16, 'aktif', '2026-01-15 09:00:00'),
(80, 8, 17, 'aktif', '2026-01-15 09:00:00'),
(81, 9, 18, 'aktif', '2026-01-15 09:00:00'),
(82, 9, 19, 'aktif', '2026-01-15 09:00:00'),
(83, 9, 20, 'aktif', '2026-01-15 09:00:00'),
(84, 9, 21, 'aktif', '2026-01-15 09:00:00'),
(85, 9, 22, 'aktif', '2026-01-15 09:00:00'),
(86, 10, 18, 'aktif', '2026-01-15 09:00:00'),
(87, 10, 19, 'aktif', '2026-01-15 09:00:00'),
(88, 10, 20, 'aktif', '2026-01-15 09:00:00'),
(89, 10, 21, 'aktif', '2026-01-15 09:00:00'),
(90, 10, 22, 'aktif', '2026-01-15 09:00:00'),
(91, 11, 18, 'aktif', '2026-01-15 09:00:00'),
(92, 11, 19, 'aktif', '2026-01-15 09:00:00'),
(93, 11, 20, 'aktif', '2026-01-15 09:00:00'),
(94, 11, 21, 'aktif', '2026-01-15 09:00:00'),
(95, 11, 22, 'aktif', '2026-01-15 09:00:00'),
(96, 12, 18, 'aktif', '2026-01-15 09:00:00'),
(97, 12, 19, 'aktif', '2026-01-15 09:00:00'),
(98, 12, 20, 'aktif', '2026-01-15 09:00:00'),
(99, 12, 21, 'aktif', '2026-01-15 09:00:00'),
(100, 12, 22, 'aktif', '2026-01-15 09:00:00'),
(101, 13, 18, 'aktif', '2026-01-15 09:00:00'),
(102, 13, 19, 'aktif', '2026-01-15 09:00:00'),
(103, 13, 20, 'aktif', '2026-01-15 09:00:00'),
(104, 13, 21, 'aktif', '2026-01-15 09:00:00'),
(105, 13, 22, 'aktif', '2026-01-15 09:00:00'),
(106, 14, 18, 'aktif', '2026-01-15 09:00:00'),
(107, 14, 19, 'aktif', '2026-01-15 09:00:00'),
(108, 14, 20, 'aktif', '2026-01-15 09:00:00'),
(109, 14, 21, 'aktif', '2026-01-15 09:00:00'),
(110, 14, 22, 'aktif', '2026-01-15 09:00:00'),
(111, 15, 18, 'aktif', '2026-01-15 09:00:00'),
(112, 15, 19, 'aktif', '2026-01-15 09:00:00'),
(113, 15, 20, 'aktif', '2026-01-15 09:00:00'),
(114, 15, 21, 'aktif', '2026-01-15 09:00:00'),
(115, 15, 22, 'aktif', '2026-01-15 09:00:00'),
(116, 16, 18, 'aktif', '2026-01-15 09:00:00'),
(117, 16, 19, 'aktif', '2026-01-15 09:00:00'),
(118, 16, 20, 'aktif', '2026-01-15 09:00:00'),
(119, 16, 21, 'aktif', '2026-01-15 09:00:00'),
(120, 16, 22, 'aktif', '2026-01-15 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email_input` varchar(150) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa_profiles`
--

CREATE TABLE `mahasiswa_profiles` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(20) NOT NULL,
  `program_studi` varchar(100) NOT NULL,
  `angkatan` year(4) DEFAULT NULL,
  `semester` tinyint(3) UNSIGNED DEFAULT NULL,
  `ip_kumulatif` decimal(3,2) DEFAULT NULL,
  `total_sks` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `status_akademik` enum('aktif','cuti','lulus','nonaktif') NOT NULL DEFAULT 'aktif',
  `alamat` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswa_profiles`
--

INSERT INTO `mahasiswa_profiles` (`user_id`, `nim`, `program_studi`, `angkatan`, `semester`, `ip_kumulatif`, `total_sks`, `status_akademik`, `alamat`, `tanggal_lahir`, `jenis_kelamin`) VALUES
(4, '202343500355', 'Teknik Informatika', '2023', 6, 3.58, 120, 'aktif', 'Jakarta', '2005-01-24', 'L'),
(5, '202343500412', 'Teknik Informatika', '2023', 6, 3.31, 120, 'aktif', 'Jakarta', '2005-04-05', 'L'),
(10, '2023435000101', 'Teknik Informatika', '2023', 6, 3.65, 120, 'aktif', 'Jakarta', '2005-11-24', 'P'),
(11, '2023435000102', 'Teknik Informatika', '2023', 6, 3.77, 120, 'aktif', 'Jakarta', '2005-02-19', 'L'),
(12, '2023435000103', 'Teknik Informatika', '2023', 6, 3.42, 120, 'aktif', 'Jakarta', '2005-01-03', 'P'),
(13, '2023435000104', 'Teknik Informatika', '2023', 6, 3.26, 120, 'aktif', 'Jakarta', '2005-09-20', 'L'),
(14, '2023435000105', 'Teknik Informatika', '2023', 6, 3.12, 120, 'aktif', 'Jakarta', '2005-04-23', 'P'),
(15, '2023435000106', 'Teknik Informatika', '2023', 6, 3.59, 120, 'aktif', 'Jakarta', '2005-09-14', 'L'),
(16, '2023435000107', 'Teknik Informatika', '2023', 6, 3.27, 120, 'aktif', 'Jakarta', '2005-10-09', 'P'),
(17, '2023435000108', 'Teknik Informatika', '2023', 6, 3.71, 120, 'aktif', 'Jakarta', '2005-01-25', 'L'),
(18, '2023435000109', 'Teknik Informatika', '2023', 6, 3.70, 120, 'aktif', 'Jakarta', '2005-12-14', 'P'),
(19, '2023435000110', 'Teknik Informatika', '2023', 6, 3.36, 120, 'aktif', 'Jakarta', '2005-03-07', 'L'),
(20, '2023435000111', 'Teknik Informatika', '2023', 6, 3.82, 120, 'aktif', 'Jakarta', '2005-06-04', 'P'),
(21, '2023435000112', 'Teknik Informatika', '2023', 6, 3.17, 120, 'aktif', 'Jakarta', '2005-02-12', 'L'),
(22, '2023435000113', 'Teknik Informatika', '2023', 6, 3.74, 120, 'aktif', 'Jakarta', '2005-10-09', 'P');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `sks` tinyint(3) UNSIGNED NOT NULL DEFAULT 3,
  `deskripsi` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id`, `kode`, `nama`, `sks`, `deskripsi`, `created_at`) VALUES
(1, 'CS-204', 'Interaksi Manusia dan Komputer', 3, 'Prinsip desain antarmuka dan pengalaman pengguna.', '2026-01-10 09:00:00'),
(2, 'CS-312', 'Pemrograman Web Lanjut', 3, 'Framework modern, REST API, dan arsitektur aplikasi web.', '2026-01-10 09:00:00'),
(3, 'CS-320', 'Kecerdasan Buatan', 3, 'Pencarian, penalaran, dan dasar pembelajaran mesin.', '2026-01-10 09:00:00'),
(4, 'CS-330', 'Jaringan Komputer Lanjut', 3, 'Routing, keamanan jaringan, dan protokol lanjutan.', '2026-01-10 09:00:00'),
(5, 'CS-340', 'Rekayasa Perangkat Lunak', 3, 'Proses pengembangan, analisis kebutuhan, dan pengujian.', '2026-01-10 09:00:00'),
(6, 'CS-350', 'Basis Data Terdistribusi', 3, 'Replikasi, sharding, dan konsistensi data.', '2026-01-10 09:00:00'),
(7, 'CS-360', 'Keamanan Sistem Informasi', 3, 'Kriptografi, manajemen risiko, dan keamanan aplikasi.', '2026-01-10 09:00:00'),
(8, 'CS-370', 'Metodologi Penelitian', 2, 'Perancangan penelitian dan penulisan ilmiah.', '2026-01-10 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pertemuan_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(200) NOT NULL,
  `tipe` enum('pdf','video','tautan','dokumen','lainnya') NOT NULL DEFAULT 'pdf',
  `file_url` varchar(255) DEFAULT NULL,
  `ukuran_kb` int(10) UNSIGNED DEFAULT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `pertemuan_id`, `judul`, `tipe`, `file_url`, `ukuran_kb`, `uploaded_by`, `created_at`) VALUES
(1, 1, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk1_p1.pdf', 3505, 2, '2026-05-21 09:00:00'),
(2, 2, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk1_p2.pdf', 377, 2, '2026-05-21 09:00:00'),
(3, 3, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk1_p3.txt', NULL, 2, '2026-05-21 09:00:00'),
(4, 6, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk2_p1.pdf', 3188, 8, '2026-05-21 09:00:00'),
(5, 7, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk2_p2.pdf', 2081, 8, '2026-05-21 09:00:00'),
(6, 8, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk2_p3.txt', NULL, 8, '2026-05-21 09:00:00'),
(7, 11, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk3_p1.pdf', 2396, 6, '2026-05-21 09:00:00'),
(8, 12, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk3_p2.pdf', 711, 6, '2026-05-21 09:00:00'),
(9, 13, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk3_p3.txt', NULL, 6, '2026-05-21 09:00:00'),
(10, 16, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk4_p1.pdf', 3977, 7, '2026-05-21 09:00:00'),
(11, 17, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk4_p2.pdf', 1750, 7, '2026-05-21 09:00:00'),
(12, 18, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk4_p3.txt', NULL, 7, '2026-05-21 09:00:00'),
(13, 21, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk5_p1.pdf', 522, 3, '2026-05-21 09:00:00'),
(14, 22, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk5_p2.pdf', 2461, 3, '2026-05-21 09:00:00'),
(15, 23, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk5_p3.txt', NULL, 3, '2026-05-21 09:00:00'),
(16, 26, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk6_p1.pdf', 1400, 8, '2026-05-21 09:00:00'),
(17, 27, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk6_p2.pdf', 3597, 8, '2026-05-21 09:00:00'),
(18, 28, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk6_p3.txt', NULL, 8, '2026-05-21 09:00:00'),
(19, 31, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk7_p1.pdf', 2774, 9, '2026-05-21 09:00:00'),
(20, 32, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk7_p2.pdf', 2733, 9, '2026-05-21 09:00:00'),
(21, 33, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk7_p3.txt', NULL, 9, '2026-05-21 09:00:00'),
(22, 36, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk8_p1.pdf', 3826, 9, '2026-05-21 09:00:00'),
(23, 37, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk8_p2.pdf', 3729, 9, '2026-05-21 09:00:00'),
(24, 38, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk8_p3.txt', NULL, 9, '2026-05-21 09:00:00'),
(25, 41, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk1_p1.pdf', 1681, 2, '2026-05-21 09:00:00'),
(26, 42, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk1_p2.pdf', 2564, 2, '2026-05-21 09:00:00'),
(27, 43, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk1_p3.txt', NULL, 2, '2026-05-21 09:00:00'),
(28, 46, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk2_p1.pdf', 987, 8, '2026-05-21 09:00:00'),
(29, 47, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk2_p2.pdf', 3085, 8, '2026-05-21 09:00:00'),
(30, 48, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk2_p3.txt', NULL, 8, '2026-05-21 09:00:00'),
(31, 51, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk3_p1.pdf', 484, 6, '2026-05-21 09:00:00'),
(32, 52, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk3_p2.pdf', 387, 6, '2026-05-21 09:00:00'),
(33, 53, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk3_p3.txt', NULL, 6, '2026-05-21 09:00:00'),
(34, 56, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk4_p1.pdf', 2908, 7, '2026-05-21 09:00:00'),
(35, 57, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk4_p2.pdf', 1133, 7, '2026-05-21 09:00:00'),
(36, 58, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk4_p3.txt', NULL, 7, '2026-05-21 09:00:00'),
(37, 61, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk5_p1.pdf', 3366, 3, '2026-05-21 09:00:00'),
(38, 62, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk5_p2.pdf', 1385, 3, '2026-05-21 09:00:00'),
(39, 63, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk5_p3.txt', NULL, 3, '2026-05-21 09:00:00'),
(40, 66, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk6_p1.pdf', 526, 9, '2026-05-21 09:00:00'),
(41, 67, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk6_p2.pdf', 3703, 9, '2026-05-21 09:00:00'),
(42, 68, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk6_p3.txt', NULL, 9, '2026-05-21 09:00:00'),
(43, 71, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk7_p1.pdf', 1153, 9, '2026-05-21 09:00:00'),
(44, 72, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk7_p2.pdf', 3749, 9, '2026-05-21 09:00:00'),
(45, 73, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk7_p3.txt', NULL, 9, '2026-05-21 09:00:00'),
(46, 76, 'Slide Pengantar dan Kontrak Kuliah Pertemuan 1', 'pdf', 'uploads/materi/mk8_p1.pdf', 613, 6, '2026-05-21 09:00:00'),
(47, 77, 'Slide Konsep Dasar Pertemuan 2', 'video', 'uploads/materi/mk8_p2.pdf', 1756, 6, '2026-05-21 09:00:00'),
(48, 78, 'Slide Studi Kasus dan Praktik Pertemuan 3', 'tautan', 'uploads/materi/mk8_p3.txt', NULL, 6, '2026-05-21 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` varchar(500) DEFAULT NULL,
  `tipe` enum('tugas','presensi','forum','sistem') NOT NULL DEFAULT 'sistem',
  `link_url` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id`, `user_id`, `judul`, `isi`, `tipe`, `link_url`, `is_read`, `created_at`) VALUES
(1, 4, 'Tugas baru: Analisis Heuristik Aplikasi', 'Dosen menambahkan tugas baru di kelas IMK R6A.', 'tugas', 'notifikasi', 0, '2026-07-03 09:00:00'),
(2, 4, 'Nilai tugas keluar', 'Tugas Analisis Heuristik telah dinilai.', 'tugas', 'notifikasi', 0, '2026-07-03 09:00:00'),
(3, 4, 'Presensi dibuka', 'Presensi pertemuan hari ini telah dibuka.', 'presensi', 'notifikasi', 1, '2026-07-03 09:00:00'),
(4, 4, 'Balasan forum baru', 'Ada balasan baru pada diskusi kelas kamu.', 'forum', 'notifikasi', 1, '2026-07-03 09:00:00'),
(5, 4, 'Selamat datang di MyLMS', 'Akun kamu berhasil diaktifkan.', 'sistem', 'notifikasi', 1, '2026-07-03 09:00:00'),
(6, 5, 'Tugas baru: Analisis Heuristik Aplikasi', 'Dosen menambahkan tugas baru di kelas IMK R6A.', 'tugas', 'notifikasi', 1, '2026-07-03 09:00:00'),
(7, 5, 'Nilai tugas keluar', 'Tugas Analisis Heuristik telah dinilai.', 'tugas', 'notifikasi', 1, '2026-07-03 09:00:00'),
(8, 5, 'Presensi dibuka', 'Presensi pertemuan hari ini telah dibuka.', 'presensi', 'notifikasi', 1, '2026-07-03 09:00:00'),
(9, 5, 'Balasan forum baru', 'Ada balasan baru pada diskusi kelas kamu.', 'forum', 'notifikasi', 1, '2026-07-03 09:00:00'),
(10, 5, 'Selamat datang di MyLMS', 'Akun kamu berhasil diaktifkan.', 'sistem', 'notifikasi', 1, '2026-07-03 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pertemuan`
--

CREATE TABLE `pertemuan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `urutan` smallint(5) UNSIGNED NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `ruang` varchar(50) DEFAULT NULL,
  `presensi_buka` datetime DEFAULT NULL,
  `presensi_tutup` datetime DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pertemuan`
--

INSERT INTO `pertemuan` (`id`, `kelas_id`, `urutan`, `judul`, `deskripsi`, `tanggal`, `jam_mulai`, `jam_selesai`, `ruang`, `presensi_buka`, `presensi_tutup`, `is_published`, `created_at`) VALUES
(1, 1, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6A.', '2026-06-01', '08:00:00', '10:30:00', 'Lab Multimedia 2', '2026-06-01 08:00:00', '2026-06-01 08:30:00', 1, '2026-05-20 09:00:00'),
(2, 1, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6A.', '2026-06-08', '08:00:00', '10:30:00', 'Lab Multimedia 2', '2026-06-08 08:00:00', '2026-06-08 08:30:00', 1, '2026-05-20 09:00:00'),
(3, 1, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6A.', '2026-06-15', '08:00:00', '10:30:00', 'Lab Multimedia 2', '2026-06-15 08:00:00', '2026-06-15 08:30:00', 1, '2026-05-20 09:00:00'),
(4, 1, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6A.', '2026-06-22', '08:00:00', '10:30:00', 'Lab Multimedia 2', '2026-06-22 08:00:00', '2026-06-22 08:30:00', 1, '2026-05-20 09:00:00'),
(5, 1, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6A.', '2026-06-29', '08:00:00', '10:30:00', 'Lab Multimedia 2', '2026-06-29 08:00:00', '2026-06-29 08:30:00', 1, '2026-05-20 09:00:00'),
(6, 2, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6A.', '2026-06-01', '13:00:00', '15:30:00', 'Lab RPL 1', '2026-06-01 13:00:00', '2026-06-01 13:30:00', 1, '2026-05-20 09:00:00'),
(7, 2, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6A.', '2026-06-08', '13:00:00', '15:30:00', 'Lab RPL 1', '2026-06-08 13:00:00', '2026-06-08 13:30:00', 1, '2026-05-20 09:00:00'),
(8, 2, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6A.', '2026-06-15', '13:00:00', '15:30:00', 'Lab RPL 1', '2026-06-15 13:00:00', '2026-06-15 13:30:00', 1, '2026-05-20 09:00:00'),
(9, 2, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6A.', '2026-06-22', '13:00:00', '15:30:00', 'Lab RPL 1', '2026-06-22 13:00:00', '2026-06-22 13:30:00', 1, '2026-05-20 09:00:00'),
(10, 2, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6A.', '2026-06-29', '13:00:00', '15:30:00', 'Lab RPL 1', '2026-06-29 13:00:00', '2026-06-29 13:30:00', 1, '2026-05-20 09:00:00'),
(11, 3, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6A.', '2026-06-02', '08:00:00', '10:30:00', 'Ruang 6.2', '2026-06-02 08:00:00', '2026-06-02 08:30:00', 1, '2026-05-20 09:00:00'),
(12, 3, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6A.', '2026-06-09', '08:00:00', '10:30:00', 'Ruang 6.2', '2026-06-09 08:00:00', '2026-06-09 08:30:00', 1, '2026-05-20 09:00:00'),
(13, 3, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6A.', '2026-06-16', '08:00:00', '10:30:00', 'Ruang 6.2', '2026-06-16 08:00:00', '2026-06-16 08:30:00', 1, '2026-05-20 09:00:00'),
(14, 3, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6A.', '2026-06-23', '08:00:00', '10:30:00', 'Ruang 6.2', '2026-06-23 08:00:00', '2026-06-23 08:30:00', 1, '2026-05-20 09:00:00'),
(15, 3, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6A.', '2026-06-30', '08:00:00', '10:30:00', 'Ruang 6.2', '2026-06-30 08:00:00', '2026-06-30 08:30:00', 1, '2026-05-20 09:00:00'),
(16, 4, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6A.', '2026-06-02', '13:00:00', '15:30:00', 'Lab Jaringan', '2026-06-02 13:00:00', '2026-06-02 13:30:00', 1, '2026-05-20 09:00:00'),
(17, 4, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6A.', '2026-06-09', '13:00:00', '15:30:00', 'Lab Jaringan', '2026-06-09 13:00:00', '2026-06-09 13:30:00', 1, '2026-05-20 09:00:00'),
(18, 4, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6A.', '2026-06-16', '13:00:00', '15:30:00', 'Lab Jaringan', '2026-06-16 13:00:00', '2026-06-16 13:30:00', 1, '2026-05-20 09:00:00'),
(19, 4, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6A.', '2026-06-23', '13:00:00', '15:30:00', 'Lab Jaringan', '2026-06-23 13:00:00', '2026-06-23 13:30:00', 1, '2026-05-20 09:00:00'),
(20, 4, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6A.', '2026-06-30', '13:00:00', '15:30:00', 'Lab Jaringan', '2026-06-30 13:00:00', '2026-06-30 13:30:00', 1, '2026-05-20 09:00:00'),
(21, 5, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6A.', '2026-06-03', '08:00:00', '10:30:00', 'Ruang 6.3', '2026-06-03 08:00:00', '2026-06-03 08:30:00', 1, '2026-05-20 09:00:00'),
(22, 5, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6A.', '2026-06-10', '08:00:00', '10:30:00', 'Ruang 6.3', '2026-06-10 08:00:00', '2026-06-10 08:30:00', 1, '2026-05-20 09:00:00'),
(23, 5, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6A.', '2026-06-17', '08:00:00', '10:30:00', 'Ruang 6.3', '2026-06-17 08:00:00', '2026-06-17 08:30:00', 1, '2026-05-20 09:00:00'),
(24, 5, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6A.', '2026-06-24', '08:00:00', '10:30:00', 'Ruang 6.3', '2026-06-24 08:00:00', '2026-06-24 08:30:00', 1, '2026-05-20 09:00:00'),
(25, 5, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6A.', '2026-07-01', '08:00:00', '10:30:00', 'Ruang 6.3', '2026-07-01 08:00:00', '2026-07-01 08:30:00', 1, '2026-05-20 09:00:00'),
(26, 6, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6A.', '2026-06-03', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-06-03 13:00:00', '2026-06-03 13:30:00', 1, '2026-05-20 09:00:00'),
(27, 6, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6A.', '2026-06-10', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-06-10 13:00:00', '2026-06-10 13:30:00', 1, '2026-05-20 09:00:00'),
(28, 6, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6A.', '2026-06-17', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-06-17 13:00:00', '2026-06-17 13:30:00', 1, '2026-05-20 09:00:00'),
(29, 6, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6A.', '2026-06-24', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-06-24 13:00:00', '2026-06-24 13:30:00', 1, '2026-05-20 09:00:00'),
(30, 6, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6A.', '2026-07-01', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-07-01 13:00:00', '2026-07-01 13:30:00', 1, '2026-05-20 09:00:00'),
(31, 7, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6A.', '2026-06-04', '08:00:00', '10:30:00', 'Ruang 6.4', '2026-06-04 08:00:00', '2026-06-04 08:30:00', 1, '2026-05-20 09:00:00'),
(32, 7, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6A.', '2026-06-11', '08:00:00', '10:30:00', 'Ruang 6.4', '2026-06-11 08:00:00', '2026-06-11 08:30:00', 1, '2026-05-20 09:00:00'),
(33, 7, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6A.', '2026-06-18', '08:00:00', '10:30:00', 'Ruang 6.4', '2026-06-18 08:00:00', '2026-06-18 08:30:00', 1, '2026-05-20 09:00:00'),
(34, 7, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6A.', '2026-06-25', '08:00:00', '10:30:00', 'Ruang 6.4', '2026-06-25 08:00:00', '2026-06-25 08:30:00', 1, '2026-05-20 09:00:00'),
(35, 7, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6A.', '2026-07-02', '08:00:00', '10:30:00', 'Ruang 6.4', '2026-07-02 08:00:00', '2026-07-02 08:30:00', 1, '2026-05-20 09:00:00'),
(36, 8, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6A.', '2026-06-05', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-06-05 08:00:00', '2026-06-05 08:30:00', 1, '2026-05-20 09:00:00'),
(37, 8, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6A.', '2026-06-12', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-06-12 08:00:00', '2026-06-12 08:30:00', 1, '2026-05-20 09:00:00'),
(38, 8, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6A.', '2026-06-19', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-06-19 08:00:00', '2026-06-19 08:30:00', 1, '2026-05-20 09:00:00'),
(39, 8, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6A.', '2026-06-26', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-06-26 08:00:00', '2026-06-26 08:30:00', 1, '2026-05-20 09:00:00'),
(40, 8, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6A.', '2026-07-03', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-07-03 08:00:00', '2026-07-03 08:30:00', 1, '2026-05-20 09:00:00'),
(41, 9, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6B.', '2026-06-01', '13:00:00', '15:30:00', 'Lab Multimedia 2', '2026-06-01 13:00:00', '2026-06-01 13:30:00', 1, '2026-05-20 09:00:00'),
(42, 9, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6B.', '2026-06-08', '13:00:00', '15:30:00', 'Lab Multimedia 2', '2026-06-08 13:00:00', '2026-06-08 13:30:00', 1, '2026-05-20 09:00:00'),
(43, 9, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6B.', '2026-06-15', '13:00:00', '15:30:00', 'Lab Multimedia 2', '2026-06-15 13:00:00', '2026-06-15 13:30:00', 1, '2026-05-20 09:00:00'),
(44, 9, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6B.', '2026-06-22', '13:00:00', '15:30:00', 'Lab Multimedia 2', '2026-06-22 13:00:00', '2026-06-22 13:30:00', 1, '2026-05-20 09:00:00'),
(45, 9, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6B.', '2026-06-29', '13:00:00', '15:30:00', 'Lab Multimedia 2', '2026-06-29 13:00:00', '2026-06-29 13:30:00', 1, '2026-05-20 09:00:00'),
(46, 10, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6B.', '2026-06-02', '08:00:00', '10:30:00', 'Lab RPL 1', '2026-06-02 08:00:00', '2026-06-02 08:30:00', 1, '2026-05-20 09:00:00'),
(47, 10, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6B.', '2026-06-09', '08:00:00', '10:30:00', 'Lab RPL 1', '2026-06-09 08:00:00', '2026-06-09 08:30:00', 1, '2026-05-20 09:00:00'),
(48, 10, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6B.', '2026-06-16', '08:00:00', '10:30:00', 'Lab RPL 1', '2026-06-16 08:00:00', '2026-06-16 08:30:00', 1, '2026-05-20 09:00:00'),
(49, 10, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6B.', '2026-06-23', '08:00:00', '10:30:00', 'Lab RPL 1', '2026-06-23 08:00:00', '2026-06-23 08:30:00', 1, '2026-05-20 09:00:00'),
(50, 10, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6B.', '2026-06-30', '08:00:00', '10:30:00', 'Lab RPL 1', '2026-06-30 08:00:00', '2026-06-30 08:30:00', 1, '2026-05-20 09:00:00'),
(51, 11, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6B.', '2026-06-02', '13:00:00', '15:30:00', 'Ruang 6.2', '2026-06-02 13:00:00', '2026-06-02 13:30:00', 1, '2026-05-20 09:00:00'),
(52, 11, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6B.', '2026-06-09', '13:00:00', '15:30:00', 'Ruang 6.2', '2026-06-09 13:00:00', '2026-06-09 13:30:00', 1, '2026-05-20 09:00:00'),
(53, 11, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6B.', '2026-06-16', '13:00:00', '15:30:00', 'Ruang 6.2', '2026-06-16 13:00:00', '2026-06-16 13:30:00', 1, '2026-05-20 09:00:00'),
(54, 11, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6B.', '2026-06-23', '13:00:00', '15:30:00', 'Ruang 6.2', '2026-06-23 13:00:00', '2026-06-23 13:30:00', 1, '2026-05-20 09:00:00'),
(55, 11, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6B.', '2026-06-30', '13:00:00', '15:30:00', 'Ruang 6.2', '2026-06-30 13:00:00', '2026-06-30 13:30:00', 1, '2026-05-20 09:00:00'),
(56, 12, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6B.', '2026-06-03', '08:00:00', '10:30:00', 'Lab Jaringan', '2026-06-03 08:00:00', '2026-06-03 08:30:00', 1, '2026-05-20 09:00:00'),
(57, 12, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6B.', '2026-06-10', '08:00:00', '10:30:00', 'Lab Jaringan', '2026-06-10 08:00:00', '2026-06-10 08:30:00', 1, '2026-05-20 09:00:00'),
(58, 12, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6B.', '2026-06-17', '08:00:00', '10:30:00', 'Lab Jaringan', '2026-06-17 08:00:00', '2026-06-17 08:30:00', 1, '2026-05-20 09:00:00'),
(59, 12, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6B.', '2026-06-24', '08:00:00', '10:30:00', 'Lab Jaringan', '2026-06-24 08:00:00', '2026-06-24 08:30:00', 1, '2026-05-20 09:00:00'),
(60, 12, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6B.', '2026-07-01', '08:00:00', '10:30:00', 'Lab Jaringan', '2026-07-01 08:00:00', '2026-07-01 08:30:00', 1, '2026-05-20 09:00:00'),
(61, 13, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6B.', '2026-06-03', '13:00:00', '15:30:00', 'Ruang 6.3', '2026-06-03 13:00:00', '2026-06-03 13:30:00', 1, '2026-05-20 09:00:00'),
(62, 13, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6B.', '2026-06-10', '13:00:00', '15:30:00', 'Ruang 6.3', '2026-06-10 13:00:00', '2026-06-10 13:30:00', 1, '2026-05-20 09:00:00'),
(63, 13, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6B.', '2026-06-17', '13:00:00', '15:30:00', 'Ruang 6.3', '2026-06-17 13:00:00', '2026-06-17 13:30:00', 1, '2026-05-20 09:00:00'),
(64, 13, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6B.', '2026-06-24', '13:00:00', '15:30:00', 'Ruang 6.3', '2026-06-24 13:00:00', '2026-06-24 13:30:00', 1, '2026-05-20 09:00:00'),
(65, 13, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6B.', '2026-07-01', '13:00:00', '15:30:00', 'Ruang 6.3', '2026-07-01 13:00:00', '2026-07-01 13:30:00', 1, '2026-05-20 09:00:00'),
(66, 14, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6B.', '2026-06-04', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-06-04 13:00:00', '2026-06-04 13:30:00', 1, '2026-05-20 09:00:00'),
(67, 14, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6B.', '2026-06-11', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-06-11 13:00:00', '2026-06-11 13:30:00', 1, '2026-05-20 09:00:00'),
(68, 14, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6B.', '2026-06-18', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-06-18 13:00:00', '2026-06-18 13:30:00', 1, '2026-05-20 09:00:00'),
(69, 14, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6B.', '2026-06-25', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-06-25 13:00:00', '2026-06-25 13:30:00', 1, '2026-05-20 09:00:00'),
(70, 14, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6B.', '2026-07-02', '13:00:00', '15:30:00', 'Lab Basis Data', '2026-07-02 13:00:00', '2026-07-02 13:30:00', 1, '2026-05-20 09:00:00'),
(71, 15, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6B.', '2026-06-05', '10:00:00', '11:40:00', 'Ruang 6.4', '2026-06-05 10:00:00', '2026-06-05 10:30:00', 1, '2026-05-20 09:00:00'),
(72, 15, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6B.', '2026-06-12', '10:00:00', '11:40:00', 'Ruang 6.4', '2026-06-12 10:00:00', '2026-06-12 10:30:00', 1, '2026-05-20 09:00:00'),
(73, 15, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6B.', '2026-06-19', '10:00:00', '11:40:00', 'Ruang 6.4', '2026-06-19 10:00:00', '2026-06-19 10:30:00', 1, '2026-05-20 09:00:00'),
(74, 15, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6B.', '2026-06-26', '10:00:00', '11:40:00', 'Ruang 6.4', '2026-06-26 10:00:00', '2026-06-26 10:30:00', 1, '2026-05-20 09:00:00'),
(75, 15, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6B.', '2026-07-03', '10:00:00', '11:40:00', 'Ruang 6.4', '2026-07-03 10:00:00', '2026-07-03 10:30:00', 1, '2026-05-20 09:00:00'),
(76, 16, 1, 'Pertemuan 1 - Pengantar dan Kontrak Kuliah', 'Materi pengantar dan kontrak kuliah untuk R6B.', '2026-06-04', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-06-04 08:00:00', '2026-06-04 08:30:00', 1, '2026-05-20 09:00:00'),
(77, 16, 2, 'Pertemuan 2 - Konsep Dasar', 'Materi konsep dasar untuk R6B.', '2026-06-11', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-06-11 08:00:00', '2026-06-11 08:30:00', 1, '2026-05-20 09:00:00'),
(78, 16, 3, 'Pertemuan 3 - Studi Kasus dan Praktik', 'Materi studi kasus dan praktik untuk R6B.', '2026-06-18', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-06-18 08:00:00', '2026-06-18 08:30:00', 1, '2026-05-20 09:00:00'),
(79, 16, 4, 'Pertemuan 4 - Analisis Lanjutan', 'Materi analisis lanjutan untuk R6B.', '2026-06-25', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-06-25 08:00:00', '2026-06-25 08:30:00', 1, '2026-05-20 09:00:00'),
(80, 16, 5, 'Pertemuan 5 - Evaluasi Tengah Semester', 'Materi evaluasi tengah semester untuk R6B.', '2026-07-02', '08:00:00', '09:40:00', 'Ruang 6.5', '2026-07-02 08:00:00', '2026-07-02 08:30:00', 1, '2026-05-20 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `presensi`
--

CREATE TABLE `presensi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pertemuan_id` bigint(20) UNSIGNED NOT NULL,
  `mahasiswa_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('hadir','izin','sakit','alpa') NOT NULL DEFAULT 'alpa',
  `waktu_absen` datetime DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `presensi`
--

INSERT INTO `presensi` (`id`, `pertemuan_id`, `mahasiswa_id`, `status`, `waktu_absen`, `keterangan`) VALUES
(1, 1, 4, 'hadir', '2026-06-01 08:10:00', NULL),
(2, 1, 5, 'izin', NULL, 'Surat izin'),
(3, 1, 10, 'hadir', '2026-06-01 08:05:00', NULL),
(4, 1, 11, 'hadir', '2026-06-01 08:04:00', NULL),
(5, 1, 12, 'hadir', '2026-06-01 08:10:00', NULL),
(6, 1, 13, 'hadir', '2026-06-01 08:09:00', NULL),
(7, 1, 14, 'hadir', '2026-06-01 08:08:00', NULL),
(8, 1, 15, 'hadir', '2026-06-01 08:02:00', NULL),
(9, 1, 16, 'hadir', '2026-06-01 08:04:00', NULL),
(10, 1, 17, 'alpa', NULL, NULL),
(11, 2, 4, 'hadir', '2026-06-08 08:08:00', NULL),
(12, 2, 5, 'hadir', '2026-06-08 08:05:00', NULL),
(13, 2, 10, 'izin', NULL, 'Surat izin'),
(14, 2, 11, 'hadir', '2026-06-08 08:03:00', NULL),
(15, 2, 12, 'izin', NULL, 'Surat izin'),
(16, 2, 13, 'hadir', '2026-06-08 08:06:00', NULL),
(17, 2, 14, 'hadir', '2026-06-08 08:03:00', NULL),
(18, 2, 15, 'sakit', NULL, 'Surat sakit'),
(19, 2, 16, 'hadir', '2026-06-08 08:05:00', NULL),
(20, 2, 17, 'hadir', '2026-06-08 08:07:00', NULL),
(21, 3, 4, 'hadir', '2026-06-15 08:10:00', NULL),
(22, 3, 5, 'hadir', '2026-06-15 08:04:00', NULL),
(23, 3, 10, 'hadir', '2026-06-15 08:08:00', NULL),
(24, 3, 11, 'hadir', '2026-06-15 08:09:00', NULL),
(25, 3, 12, 'hadir', '2026-06-15 08:09:00', NULL),
(26, 3, 13, 'hadir', '2026-06-15 08:03:00', NULL),
(27, 3, 14, 'alpa', NULL, NULL),
(28, 3, 15, 'hadir', '2026-06-15 08:07:00', NULL),
(29, 3, 16, 'hadir', '2026-06-15 08:00:00', NULL),
(30, 3, 17, 'izin', NULL, 'Surat izin'),
(31, 4, 4, 'hadir', '2026-06-22 08:02:00', NULL),
(32, 4, 5, 'hadir', '2026-06-22 08:06:00', NULL),
(33, 4, 10, 'hadir', '2026-06-22 08:06:00', NULL),
(34, 4, 11, 'hadir', '2026-06-22 08:07:00', NULL),
(35, 4, 12, 'hadir', '2026-06-22 08:08:00', NULL),
(36, 4, 13, 'izin', NULL, 'Surat izin'),
(37, 4, 14, 'hadir', '2026-06-22 08:01:00', NULL),
(38, 4, 15, 'hadir', '2026-06-22 08:08:00', NULL),
(39, 4, 16, 'hadir', '2026-06-22 08:10:00', NULL),
(40, 4, 17, 'hadir', '2026-06-22 08:04:00', NULL),
(41, 5, 4, 'hadir', '2026-06-29 08:07:00', NULL),
(42, 5, 5, 'hadir', '2026-06-29 08:04:00', NULL),
(43, 5, 10, 'alpa', NULL, NULL),
(44, 5, 11, 'hadir', '2026-06-29 08:08:00', NULL),
(45, 5, 12, 'sakit', NULL, 'Surat sakit'),
(46, 5, 13, 'izin', NULL, 'Surat izin'),
(47, 5, 14, 'hadir', '2026-06-29 08:10:00', NULL),
(48, 5, 15, 'hadir', '2026-06-29 08:03:00', NULL),
(49, 5, 16, 'hadir', '2026-06-29 08:02:00', NULL),
(50, 5, 17, 'hadir', '2026-06-29 08:08:00', NULL),
(51, 6, 4, 'sakit', NULL, 'Surat sakit'),
(52, 6, 5, 'hadir', '2026-06-01 13:07:00', NULL),
(53, 6, 10, 'hadir', '2026-06-01 13:05:00', NULL),
(54, 6, 11, 'izin', NULL, 'Surat izin'),
(55, 6, 12, 'izin', NULL, 'Surat izin'),
(56, 6, 13, 'hadir', '2026-06-01 13:00:00', NULL),
(57, 6, 14, 'hadir', '2026-06-01 13:09:00', NULL),
(58, 6, 15, 'sakit', NULL, 'Surat sakit'),
(59, 6, 16, 'hadir', '2026-06-01 13:07:00', NULL),
(60, 6, 17, 'hadir', '2026-06-01 13:08:00', NULL),
(61, 7, 4, 'hadir', '2026-06-08 13:02:00', NULL),
(62, 7, 5, 'hadir', '2026-06-08 13:08:00', NULL),
(63, 7, 10, 'hadir', '2026-06-08 13:08:00', NULL),
(64, 7, 11, 'izin', NULL, 'Surat izin'),
(65, 7, 12, 'hadir', '2026-06-08 13:03:00', NULL),
(66, 7, 13, 'sakit', NULL, 'Surat sakit'),
(67, 7, 14, 'hadir', '2026-06-08 13:03:00', NULL),
(68, 7, 15, 'hadir', '2026-06-08 13:06:00', NULL),
(69, 7, 16, 'alpa', NULL, NULL),
(70, 7, 17, 'hadir', '2026-06-08 13:07:00', NULL),
(71, 8, 4, 'izin', NULL, 'Surat izin'),
(72, 8, 5, 'hadir', '2026-06-15 13:03:00', NULL),
(73, 8, 10, 'hadir', '2026-06-15 13:05:00', NULL),
(74, 8, 11, 'hadir', '2026-06-15 13:08:00', NULL),
(75, 8, 12, 'hadir', '2026-06-15 13:03:00', NULL),
(76, 8, 13, 'hadir', '2026-06-15 13:10:00', NULL),
(77, 8, 14, 'hadir', '2026-06-15 13:01:00', NULL),
(78, 8, 15, 'sakit', NULL, 'Surat sakit'),
(79, 8, 16, 'izin', NULL, 'Surat izin'),
(80, 8, 17, 'hadir', '2026-06-15 13:03:00', NULL),
(81, 9, 4, 'hadir', '2026-06-22 13:07:00', NULL),
(82, 9, 5, 'hadir', '2026-06-22 13:02:00', NULL),
(83, 9, 10, 'hadir', '2026-06-22 13:09:00', NULL),
(84, 9, 11, 'hadir', '2026-06-22 13:03:00', NULL),
(85, 9, 12, 'hadir', '2026-06-22 13:06:00', NULL),
(86, 9, 13, 'hadir', '2026-06-22 13:01:00', NULL),
(87, 9, 14, 'hadir', '2026-06-22 13:05:00', NULL),
(88, 9, 15, 'hadir', '2026-06-22 13:07:00', NULL),
(89, 9, 16, 'izin', NULL, 'Surat izin'),
(90, 9, 17, 'hadir', '2026-06-22 13:10:00', NULL),
(91, 10, 4, 'alpa', NULL, NULL),
(92, 10, 5, 'hadir', '2026-06-29 13:06:00', NULL),
(93, 10, 10, 'hadir', '2026-06-29 13:01:00', NULL),
(94, 10, 11, 'hadir', '2026-06-29 13:03:00', NULL),
(95, 10, 12, 'hadir', '2026-06-29 13:02:00', NULL),
(96, 10, 13, 'hadir', '2026-06-29 13:04:00', NULL),
(97, 10, 14, 'hadir', '2026-06-29 13:01:00', NULL),
(98, 10, 15, 'hadir', '2026-06-29 13:08:00', NULL),
(99, 10, 16, 'hadir', '2026-06-29 13:10:00', NULL),
(100, 10, 17, 'alpa', NULL, NULL),
(101, 11, 4, 'izin', NULL, 'Surat izin'),
(102, 11, 5, 'alpa', NULL, NULL),
(103, 11, 10, 'sakit', NULL, 'Surat sakit'),
(104, 11, 11, 'izin', NULL, 'Surat izin'),
(105, 11, 12, 'hadir', '2026-06-02 08:07:00', NULL),
(106, 11, 13, 'hadir', '2026-06-02 08:06:00', NULL),
(107, 11, 14, 'sakit', NULL, 'Surat sakit'),
(108, 11, 15, 'hadir', '2026-06-02 08:00:00', NULL),
(109, 11, 16, 'alpa', NULL, NULL),
(110, 11, 17, 'hadir', '2026-06-02 08:07:00', NULL),
(111, 12, 4, 'hadir', '2026-06-09 08:08:00', NULL),
(112, 12, 5, 'hadir', '2026-06-09 08:07:00', NULL),
(113, 12, 10, 'hadir', '2026-06-09 08:04:00', NULL),
(114, 12, 11, 'hadir', '2026-06-09 08:00:00', NULL),
(115, 12, 12, 'hadir', '2026-06-09 08:08:00', NULL),
(116, 12, 13, 'hadir', '2026-06-09 08:05:00', NULL),
(117, 12, 14, 'hadir', '2026-06-09 08:09:00', NULL),
(118, 12, 15, 'hadir', '2026-06-09 08:08:00', NULL),
(119, 12, 16, 'hadir', '2026-06-09 08:08:00', NULL),
(120, 12, 17, 'hadir', '2026-06-09 08:02:00', NULL),
(121, 13, 4, 'hadir', '2026-06-16 08:01:00', NULL),
(122, 13, 5, 'hadir', '2026-06-16 08:03:00', NULL),
(123, 13, 10, 'hadir', '2026-06-16 08:09:00', NULL),
(124, 13, 11, 'hadir', '2026-06-16 08:09:00', NULL),
(125, 13, 12, 'hadir', '2026-06-16 08:01:00', NULL),
(126, 13, 13, 'hadir', '2026-06-16 08:09:00', NULL),
(127, 13, 14, 'hadir', '2026-06-16 08:05:00', NULL),
(128, 13, 15, 'sakit', NULL, 'Surat sakit'),
(129, 13, 16, 'hadir', '2026-06-16 08:05:00', NULL),
(130, 13, 17, 'hadir', '2026-06-16 08:06:00', NULL),
(131, 14, 4, 'hadir', '2026-06-23 08:10:00', NULL),
(132, 14, 5, 'hadir', '2026-06-23 08:05:00', NULL),
(133, 14, 10, 'sakit', NULL, 'Surat sakit'),
(134, 14, 11, 'sakit', NULL, 'Surat sakit'),
(135, 14, 12, 'hadir', '2026-06-23 08:09:00', NULL),
(136, 14, 13, 'alpa', NULL, NULL),
(137, 14, 14, 'alpa', NULL, NULL),
(138, 14, 15, 'hadir', '2026-06-23 08:03:00', NULL),
(139, 14, 16, 'hadir', '2026-06-23 08:02:00', NULL),
(140, 14, 17, 'sakit', NULL, 'Surat sakit'),
(141, 15, 4, 'izin', NULL, 'Surat izin'),
(142, 15, 5, 'izin', NULL, 'Surat izin'),
(143, 15, 10, 'hadir', '2026-06-30 08:02:00', NULL),
(144, 15, 11, 'hadir', '2026-06-30 08:08:00', NULL),
(145, 15, 12, 'hadir', '2026-06-30 08:09:00', NULL),
(146, 15, 13, 'alpa', NULL, NULL),
(147, 15, 14, 'hadir', '2026-06-30 08:08:00', NULL),
(148, 15, 15, 'hadir', '2026-06-30 08:08:00', NULL),
(149, 15, 16, 'hadir', '2026-06-30 08:10:00', NULL),
(150, 15, 17, 'hadir', '2026-06-30 08:02:00', NULL),
(151, 16, 4, 'hadir', '2026-06-02 13:01:00', NULL),
(152, 16, 5, 'hadir', '2026-06-02 13:02:00', NULL),
(153, 16, 10, 'hadir', '2026-06-02 13:09:00', NULL),
(154, 16, 11, 'hadir', '2026-06-02 13:05:00', NULL),
(155, 16, 12, 'hadir', '2026-06-02 13:10:00', NULL),
(156, 16, 13, 'izin', NULL, 'Surat izin'),
(157, 16, 14, 'hadir', '2026-06-02 13:04:00', NULL),
(158, 16, 15, 'sakit', NULL, 'Surat sakit'),
(159, 16, 16, 'izin', NULL, 'Surat izin'),
(160, 16, 17, 'hadir', '2026-06-02 13:06:00', NULL),
(161, 17, 4, 'izin', NULL, 'Surat izin'),
(162, 17, 5, 'hadir', '2026-06-09 13:05:00', NULL),
(163, 17, 10, 'hadir', '2026-06-09 13:10:00', NULL),
(164, 17, 11, 'alpa', NULL, NULL),
(165, 17, 12, 'hadir', '2026-06-09 13:07:00', NULL),
(166, 17, 13, 'hadir', '2026-06-09 13:06:00', NULL),
(167, 17, 14, 'hadir', '2026-06-09 13:01:00', NULL),
(168, 17, 15, 'hadir', '2026-06-09 13:02:00', NULL),
(169, 17, 16, 'hadir', '2026-06-09 13:05:00', NULL),
(170, 17, 17, 'hadir', '2026-06-09 13:02:00', NULL),
(171, 18, 4, 'hadir', '2026-06-16 13:00:00', NULL),
(172, 18, 5, 'hadir', '2026-06-16 13:00:00', NULL),
(173, 18, 10, 'izin', NULL, 'Surat izin'),
(174, 18, 11, 'hadir', '2026-06-16 13:03:00', NULL),
(175, 18, 12, 'hadir', '2026-06-16 13:05:00', NULL),
(176, 18, 13, 'hadir', '2026-06-16 13:06:00', NULL),
(177, 18, 14, 'alpa', NULL, NULL),
(178, 18, 15, 'hadir', '2026-06-16 13:03:00', NULL),
(179, 18, 16, 'izin', NULL, 'Surat izin'),
(180, 18, 17, 'alpa', NULL, NULL),
(181, 19, 4, 'hadir', '2026-06-23 13:06:00', NULL),
(182, 19, 5, 'hadir', '2026-06-23 13:05:00', NULL),
(183, 19, 10, 'hadir', '2026-06-23 13:06:00', NULL),
(184, 19, 11, 'hadir', '2026-06-23 13:03:00', NULL),
(185, 19, 12, 'hadir', '2026-06-23 13:01:00', NULL),
(186, 19, 13, 'hadir', '2026-06-23 13:00:00', NULL),
(187, 19, 14, 'izin', NULL, 'Surat izin'),
(188, 19, 15, 'hadir', '2026-06-23 13:07:00', NULL),
(189, 19, 16, 'hadir', '2026-06-23 13:03:00', NULL),
(190, 19, 17, 'hadir', '2026-06-23 13:10:00', NULL),
(191, 20, 4, 'hadir', '2026-06-30 13:05:00', NULL),
(192, 20, 5, 'hadir', '2026-06-30 13:01:00', NULL),
(193, 20, 10, 'alpa', NULL, NULL),
(194, 20, 11, 'hadir', '2026-06-30 13:10:00', NULL),
(195, 20, 12, 'hadir', '2026-06-30 13:10:00', NULL),
(196, 20, 13, 'alpa', NULL, NULL),
(197, 20, 14, 'hadir', '2026-06-30 13:00:00', NULL),
(198, 20, 15, 'hadir', '2026-06-30 13:04:00', NULL),
(199, 20, 16, 'hadir', '2026-06-30 13:04:00', NULL),
(200, 20, 17, 'hadir', '2026-06-30 13:09:00', NULL),
(201, 21, 4, 'hadir', '2026-06-03 08:05:00', NULL),
(202, 21, 5, 'hadir', '2026-06-03 08:08:00', NULL),
(203, 21, 10, 'hadir', '2026-06-03 08:09:00', NULL),
(204, 21, 11, 'hadir', '2026-06-03 08:00:00', NULL),
(205, 21, 12, 'hadir', '2026-06-03 08:00:00', NULL),
(206, 21, 13, 'hadir', '2026-06-03 08:08:00', NULL),
(207, 21, 14, 'hadir', '2026-06-03 08:10:00', NULL),
(208, 21, 15, 'hadir', '2026-06-03 08:06:00', NULL),
(209, 21, 16, 'hadir', '2026-06-03 08:10:00', NULL),
(210, 21, 17, 'sakit', NULL, 'Surat sakit'),
(211, 22, 4, 'hadir', '2026-06-10 08:10:00', NULL),
(212, 22, 5, 'izin', NULL, 'Surat izin'),
(213, 22, 10, 'hadir', '2026-06-10 08:04:00', NULL),
(214, 22, 11, 'hadir', '2026-06-10 08:10:00', NULL),
(215, 22, 12, 'hadir', '2026-06-10 08:06:00', NULL),
(216, 22, 13, 'hadir', '2026-06-10 08:08:00', NULL),
(217, 22, 14, 'hadir', '2026-06-10 08:06:00', NULL),
(218, 22, 15, 'hadir', '2026-06-10 08:06:00', NULL),
(219, 22, 16, 'hadir', '2026-06-10 08:02:00', NULL),
(220, 22, 17, 'hadir', '2026-06-10 08:04:00', NULL),
(221, 23, 4, 'hadir', '2026-06-17 08:00:00', NULL),
(222, 23, 5, 'hadir', '2026-06-17 08:03:00', NULL),
(223, 23, 10, 'hadir', '2026-06-17 08:09:00', NULL),
(224, 23, 11, 'hadir', '2026-06-17 08:05:00', NULL),
(225, 23, 12, 'hadir', '2026-06-17 08:07:00', NULL),
(226, 23, 13, 'hadir', '2026-06-17 08:08:00', NULL),
(227, 23, 14, 'hadir', '2026-06-17 08:02:00', NULL),
(228, 23, 15, 'hadir', '2026-06-17 08:04:00', NULL),
(229, 23, 16, 'hadir', '2026-06-17 08:10:00', NULL),
(230, 23, 17, 'hadir', '2026-06-17 08:01:00', NULL),
(231, 24, 4, 'hadir', '2026-06-24 08:03:00', NULL),
(232, 24, 5, 'hadir', '2026-06-24 08:03:00', NULL),
(233, 24, 10, 'hadir', '2026-06-24 08:02:00', NULL),
(234, 24, 11, 'hadir', '2026-06-24 08:03:00', NULL),
(235, 24, 12, 'alpa', NULL, NULL),
(236, 24, 13, 'hadir', '2026-06-24 08:01:00', NULL),
(237, 24, 14, 'hadir', '2026-06-24 08:10:00', NULL),
(238, 24, 15, 'hadir', '2026-06-24 08:06:00', NULL),
(239, 24, 16, 'hadir', '2026-06-24 08:03:00', NULL),
(240, 24, 17, 'hadir', '2026-06-24 08:00:00', NULL),
(241, 25, 4, 'izin', NULL, 'Surat izin'),
(242, 25, 5, 'izin', NULL, 'Surat izin'),
(243, 25, 10, 'izin', NULL, 'Surat izin'),
(244, 25, 11, 'hadir', '2026-07-01 08:03:00', NULL),
(245, 25, 12, 'hadir', '2026-07-01 08:08:00', NULL),
(246, 25, 13, 'hadir', '2026-07-01 08:08:00', NULL),
(247, 25, 14, 'hadir', '2026-07-01 08:01:00', NULL),
(248, 25, 15, 'hadir', '2026-07-01 08:07:00', NULL),
(249, 25, 16, 'hadir', '2026-07-01 08:08:00', NULL),
(250, 25, 17, 'hadir', '2026-07-01 08:07:00', NULL),
(251, 26, 4, 'hadir', '2026-06-03 13:08:00', NULL),
(252, 26, 5, 'hadir', '2026-06-03 13:08:00', NULL),
(253, 26, 10, 'hadir', '2026-06-03 13:02:00', NULL),
(254, 26, 11, 'hadir', '2026-06-03 13:07:00', NULL),
(255, 26, 12, 'hadir', '2026-06-03 13:03:00', NULL),
(256, 26, 13, 'izin', NULL, 'Surat izin'),
(257, 26, 14, 'hadir', '2026-06-03 13:08:00', NULL),
(258, 26, 15, 'hadir', '2026-06-03 13:03:00', NULL),
(259, 26, 16, 'hadir', '2026-06-03 13:01:00', NULL),
(260, 26, 17, 'hadir', '2026-06-03 13:03:00', NULL),
(261, 27, 4, 'hadir', '2026-06-10 13:05:00', NULL),
(262, 27, 5, 'izin', NULL, 'Surat izin'),
(263, 27, 10, 'hadir', '2026-06-10 13:02:00', NULL),
(264, 27, 11, 'hadir', '2026-06-10 13:02:00', NULL),
(265, 27, 12, 'hadir', '2026-06-10 13:01:00', NULL),
(266, 27, 13, 'hadir', '2026-06-10 13:05:00', NULL),
(267, 27, 14, 'hadir', '2026-06-10 13:06:00', NULL),
(268, 27, 15, 'hadir', '2026-06-10 13:06:00', NULL),
(269, 27, 16, 'hadir', '2026-06-10 13:09:00', NULL),
(270, 27, 17, 'sakit', NULL, 'Surat sakit'),
(271, 28, 4, 'hadir', '2026-06-17 13:09:00', NULL),
(272, 28, 5, 'hadir', '2026-06-17 13:00:00', NULL),
(273, 28, 10, 'sakit', NULL, 'Surat sakit'),
(274, 28, 11, 'hadir', '2026-06-17 13:06:00', NULL),
(275, 28, 12, 'izin', NULL, 'Surat izin'),
(276, 28, 13, 'alpa', NULL, NULL),
(277, 28, 14, 'hadir', '2026-06-17 13:08:00', NULL),
(278, 28, 15, 'hadir', '2026-06-17 13:03:00', NULL),
(279, 28, 16, 'hadir', '2026-06-17 13:04:00', NULL),
(280, 28, 17, 'hadir', '2026-06-17 13:00:00', NULL),
(281, 29, 4, 'hadir', '2026-06-24 13:10:00', NULL),
(282, 29, 5, 'hadir', '2026-06-24 13:06:00', NULL),
(283, 29, 10, 'hadir', '2026-06-24 13:07:00', NULL),
(284, 29, 11, 'sakit', NULL, 'Surat sakit'),
(285, 29, 12, 'alpa', NULL, NULL),
(286, 29, 13, 'hadir', '2026-06-24 13:06:00', NULL),
(287, 29, 14, 'hadir', '2026-06-24 13:10:00', NULL),
(288, 29, 15, 'hadir', '2026-06-24 13:10:00', NULL),
(289, 29, 16, 'hadir', '2026-06-24 13:07:00', NULL),
(290, 29, 17, 'hadir', '2026-06-24 13:04:00', NULL),
(291, 30, 4, 'hadir', '2026-07-01 13:03:00', NULL),
(292, 30, 5, 'hadir', '2026-07-01 13:05:00', NULL),
(293, 30, 10, 'hadir', '2026-07-01 13:06:00', NULL),
(294, 30, 11, 'hadir', '2026-07-01 13:06:00', NULL),
(295, 30, 12, 'hadir', '2026-07-01 13:01:00', NULL),
(296, 30, 13, 'hadir', '2026-07-01 13:08:00', NULL),
(297, 30, 14, 'hadir', '2026-07-01 13:05:00', NULL),
(298, 30, 15, 'hadir', '2026-07-01 13:01:00', NULL),
(299, 30, 16, 'hadir', '2026-07-01 13:10:00', NULL),
(300, 30, 17, 'hadir', '2026-07-01 13:00:00', NULL),
(301, 31, 4, 'sakit', NULL, 'Surat sakit'),
(302, 31, 5, 'hadir', '2026-06-04 08:00:00', NULL),
(303, 31, 10, 'hadir', '2026-06-04 08:03:00', NULL),
(304, 31, 11, 'hadir', '2026-06-04 08:10:00', NULL),
(305, 31, 12, 'hadir', '2026-06-04 08:03:00', NULL),
(306, 31, 13, 'hadir', '2026-06-04 08:04:00', NULL),
(307, 31, 14, 'hadir', '2026-06-04 08:02:00', NULL),
(308, 31, 15, 'hadir', '2026-06-04 08:01:00', NULL),
(309, 31, 16, 'hadir', '2026-06-04 08:02:00', NULL),
(310, 31, 17, 'alpa', NULL, NULL),
(311, 32, 4, 'hadir', '2026-06-11 08:00:00', NULL),
(312, 32, 5, 'sakit', NULL, 'Surat sakit'),
(313, 32, 10, 'hadir', '2026-06-11 08:06:00', NULL),
(314, 32, 11, 'hadir', '2026-06-11 08:03:00', NULL),
(315, 32, 12, 'hadir', '2026-06-11 08:10:00', NULL),
(316, 32, 13, 'hadir', '2026-06-11 08:04:00', NULL),
(317, 32, 14, 'izin', NULL, 'Surat izin'),
(318, 32, 15, 'hadir', '2026-06-11 08:01:00', NULL),
(319, 32, 16, 'hadir', '2026-06-11 08:09:00', NULL),
(320, 32, 17, 'hadir', '2026-06-11 08:05:00', NULL),
(321, 33, 4, 'hadir', '2026-06-18 08:10:00', NULL),
(322, 33, 5, 'hadir', '2026-06-18 08:08:00', NULL),
(323, 33, 10, 'hadir', '2026-06-18 08:00:00', NULL),
(324, 33, 11, 'izin', NULL, 'Surat izin'),
(325, 33, 12, 'izin', NULL, 'Surat izin'),
(326, 33, 13, 'hadir', '2026-06-18 08:05:00', NULL),
(327, 33, 14, 'hadir', '2026-06-18 08:07:00', NULL),
(328, 33, 15, 'hadir', '2026-06-18 08:06:00', NULL),
(329, 33, 16, 'hadir', '2026-06-18 08:08:00', NULL),
(330, 33, 17, 'alpa', NULL, NULL),
(331, 34, 4, 'hadir', '2026-06-25 08:08:00', NULL),
(332, 34, 5, 'hadir', '2026-06-25 08:07:00', NULL),
(333, 34, 10, 'hadir', '2026-06-25 08:09:00', NULL),
(334, 34, 11, 'hadir', '2026-06-25 08:03:00', NULL),
(335, 34, 12, 'izin', NULL, 'Surat izin'),
(336, 34, 13, 'hadir', '2026-06-25 08:07:00', NULL),
(337, 34, 14, 'hadir', '2026-06-25 08:07:00', NULL),
(338, 34, 15, 'hadir', '2026-06-25 08:10:00', NULL),
(339, 34, 16, 'hadir', '2026-06-25 08:00:00', NULL),
(340, 34, 17, 'hadir', '2026-06-25 08:05:00', NULL),
(341, 35, 4, 'hadir', '2026-07-02 08:03:00', NULL),
(342, 35, 5, 'hadir', '2026-07-02 08:04:00', NULL),
(343, 35, 10, 'hadir', '2026-07-02 08:09:00', NULL),
(344, 35, 11, 'hadir', '2026-07-02 08:04:00', NULL),
(345, 35, 12, 'hadir', '2026-07-02 08:08:00', NULL),
(346, 35, 13, 'sakit', NULL, 'Surat sakit'),
(347, 35, 14, 'hadir', '2026-07-02 08:06:00', NULL),
(348, 35, 15, 'hadir', '2026-07-02 08:03:00', NULL),
(349, 35, 16, 'hadir', '2026-07-02 08:10:00', NULL),
(350, 35, 17, 'hadir', '2026-07-02 08:07:00', NULL),
(351, 36, 4, 'hadir', '2026-06-05 08:01:00', NULL),
(352, 36, 5, 'hadir', '2026-06-05 08:06:00', NULL),
(353, 36, 10, 'hadir', '2026-06-05 08:04:00', NULL),
(354, 36, 11, 'hadir', '2026-06-05 08:05:00', NULL),
(355, 36, 12, 'hadir', '2026-06-05 08:08:00', NULL),
(356, 36, 13, 'hadir', '2026-06-05 08:08:00', NULL),
(357, 36, 14, 'hadir', '2026-06-05 08:07:00', NULL),
(358, 36, 15, 'hadir', '2026-06-05 08:04:00', NULL),
(359, 36, 16, 'hadir', '2026-06-05 08:03:00', NULL),
(360, 36, 17, 'hadir', '2026-06-05 08:08:00', NULL),
(361, 37, 4, 'alpa', NULL, NULL),
(362, 37, 5, 'hadir', '2026-06-12 08:03:00', NULL),
(363, 37, 10, 'hadir', '2026-06-12 08:07:00', NULL),
(364, 37, 11, 'hadir', '2026-06-12 08:09:00', NULL),
(365, 37, 12, 'alpa', NULL, NULL),
(366, 37, 13, 'hadir', '2026-06-12 08:04:00', NULL),
(367, 37, 14, 'alpa', NULL, NULL),
(368, 37, 15, 'izin', NULL, 'Surat izin'),
(369, 37, 16, 'hadir', '2026-06-12 08:05:00', NULL),
(370, 37, 17, 'hadir', '2026-06-12 08:00:00', NULL),
(371, 38, 4, 'hadir', '2026-06-19 08:02:00', NULL),
(372, 38, 5, 'hadir', '2026-06-19 08:00:00', NULL),
(373, 38, 10, 'hadir', '2026-06-19 08:02:00', NULL),
(374, 38, 11, 'hadir', '2026-06-19 08:07:00', NULL),
(375, 38, 12, 'hadir', '2026-06-19 08:00:00', NULL),
(376, 38, 13, 'hadir', '2026-06-19 08:07:00', NULL),
(377, 38, 14, 'hadir', '2026-06-19 08:05:00', NULL),
(378, 38, 15, 'hadir', '2026-06-19 08:00:00', NULL),
(379, 38, 16, 'hadir', '2026-06-19 08:07:00', NULL),
(380, 38, 17, 'hadir', '2026-06-19 08:01:00', NULL),
(381, 39, 4, 'hadir', '2026-06-26 08:01:00', NULL),
(382, 39, 5, 'hadir', '2026-06-26 08:10:00', NULL),
(383, 39, 10, 'hadir', '2026-06-26 08:02:00', NULL),
(384, 39, 11, 'hadir', '2026-06-26 08:04:00', NULL),
(385, 39, 12, 'hadir', '2026-06-26 08:03:00', NULL),
(386, 39, 13, 'hadir', '2026-06-26 08:06:00', NULL),
(387, 39, 14, 'hadir', '2026-06-26 08:09:00', NULL),
(388, 39, 15, 'hadir', '2026-06-26 08:08:00', NULL),
(389, 39, 16, 'hadir', '2026-06-26 08:07:00', NULL),
(390, 39, 17, 'hadir', '2026-06-26 08:09:00', NULL),
(391, 41, 18, 'alpa', NULL, NULL),
(392, 41, 19, 'hadir', '2026-06-01 13:09:00', NULL),
(393, 41, 20, 'hadir', '2026-06-01 13:01:00', NULL),
(394, 41, 21, 'sakit', NULL, 'Surat sakit'),
(395, 41, 22, 'hadir', '2026-06-01 13:03:00', NULL),
(396, 42, 18, 'hadir', '2026-06-08 13:01:00', NULL),
(397, 42, 19, 'hadir', '2026-06-08 13:02:00', NULL),
(398, 42, 20, 'hadir', '2026-06-08 13:02:00', NULL),
(399, 42, 21, 'hadir', '2026-06-08 13:07:00', NULL),
(400, 42, 22, 'hadir', '2026-06-08 13:07:00', NULL),
(401, 43, 18, 'hadir', '2026-06-15 13:03:00', NULL),
(402, 43, 19, 'hadir', '2026-06-15 13:04:00', NULL),
(403, 43, 20, 'hadir', '2026-06-15 13:07:00', NULL),
(404, 43, 21, 'hadir', '2026-06-15 13:03:00', NULL),
(405, 43, 22, 'sakit', NULL, 'Surat sakit'),
(406, 44, 18, 'hadir', '2026-06-22 13:10:00', NULL),
(407, 44, 19, 'hadir', '2026-06-22 13:03:00', NULL),
(408, 44, 20, 'hadir', '2026-06-22 13:08:00', NULL),
(409, 44, 21, 'hadir', '2026-06-22 13:02:00', NULL),
(410, 44, 22, 'sakit', NULL, 'Surat sakit'),
(411, 45, 18, 'izin', NULL, 'Surat izin'),
(412, 45, 19, 'hadir', '2026-06-29 13:02:00', NULL),
(413, 45, 20, 'hadir', '2026-06-29 13:09:00', NULL),
(414, 45, 21, 'hadir', '2026-06-29 13:09:00', NULL),
(415, 45, 22, 'sakit', NULL, 'Surat sakit'),
(416, 46, 18, 'hadir', '2026-06-02 08:07:00', NULL),
(417, 46, 19, 'hadir', '2026-06-02 08:06:00', NULL),
(418, 46, 20, 'sakit', NULL, 'Surat sakit'),
(419, 46, 21, 'hadir', '2026-06-02 08:07:00', NULL),
(420, 46, 22, 'hadir', '2026-06-02 08:09:00', NULL),
(421, 47, 18, 'hadir', '2026-06-09 08:06:00', NULL),
(422, 47, 19, 'hadir', '2026-06-09 08:09:00', NULL),
(423, 47, 20, 'hadir', '2026-06-09 08:01:00', NULL),
(424, 47, 21, 'hadir', '2026-06-09 08:10:00', NULL),
(425, 47, 22, 'izin', NULL, 'Surat izin'),
(426, 48, 18, 'hadir', '2026-06-16 08:00:00', NULL),
(427, 48, 19, 'alpa', NULL, NULL),
(428, 48, 20, 'hadir', '2026-06-16 08:04:00', NULL),
(429, 48, 21, 'hadir', '2026-06-16 08:02:00', NULL),
(430, 48, 22, 'hadir', '2026-06-16 08:10:00', NULL),
(431, 49, 18, 'hadir', '2026-06-23 08:04:00', NULL),
(432, 49, 19, 'hadir', '2026-06-23 08:09:00', NULL),
(433, 49, 20, 'hadir', '2026-06-23 08:07:00', NULL),
(434, 49, 21, 'alpa', NULL, NULL),
(435, 49, 22, 'hadir', '2026-06-23 08:06:00', NULL),
(436, 50, 18, 'hadir', '2026-06-30 08:10:00', NULL),
(437, 50, 19, 'hadir', '2026-06-30 08:02:00', NULL),
(438, 50, 20, 'hadir', '2026-06-30 08:07:00', NULL),
(439, 50, 21, 'hadir', '2026-06-30 08:06:00', NULL),
(440, 50, 22, 'hadir', '2026-06-30 08:08:00', NULL),
(441, 51, 18, 'hadir', '2026-06-02 13:01:00', NULL),
(442, 51, 19, 'hadir', '2026-06-02 13:05:00', NULL),
(443, 51, 20, 'hadir', '2026-06-02 13:06:00', NULL),
(444, 51, 21, 'izin', NULL, 'Surat izin'),
(445, 51, 22, 'izin', NULL, 'Surat izin'),
(446, 52, 18, 'hadir', '2026-06-09 13:08:00', NULL),
(447, 52, 19, 'hadir', '2026-06-09 13:00:00', NULL),
(448, 52, 20, 'hadir', '2026-06-09 13:05:00', NULL),
(449, 52, 21, 'hadir', '2026-06-09 13:07:00', NULL),
(450, 52, 22, 'hadir', '2026-06-09 13:00:00', NULL),
(451, 53, 18, 'hadir', '2026-06-16 13:08:00', NULL),
(452, 53, 19, 'hadir', '2026-06-16 13:04:00', NULL),
(453, 53, 20, 'hadir', '2026-06-16 13:07:00', NULL),
(454, 53, 21, 'hadir', '2026-06-16 13:10:00', NULL),
(455, 53, 22, 'hadir', '2026-06-16 13:03:00', NULL),
(456, 54, 18, 'hadir', '2026-06-23 13:04:00', NULL),
(457, 54, 19, 'hadir', '2026-06-23 13:08:00', NULL),
(458, 54, 20, 'hadir', '2026-06-23 13:03:00', NULL),
(459, 54, 21, 'alpa', NULL, NULL),
(460, 54, 22, 'sakit', NULL, 'Surat sakit'),
(461, 55, 18, 'hadir', '2026-06-30 13:01:00', NULL),
(462, 55, 19, 'hadir', '2026-06-30 13:02:00', NULL),
(463, 55, 20, 'hadir', '2026-06-30 13:04:00', NULL),
(464, 55, 21, 'hadir', '2026-06-30 13:04:00', NULL),
(465, 55, 22, 'hadir', '2026-06-30 13:07:00', NULL),
(466, 56, 18, 'alpa', NULL, NULL),
(467, 56, 19, 'hadir', '2026-06-03 08:08:00', NULL),
(468, 56, 20, 'hadir', '2026-06-03 08:03:00', NULL),
(469, 56, 21, 'sakit', NULL, 'Surat sakit'),
(470, 56, 22, 'hadir', '2026-06-03 08:02:00', NULL),
(471, 57, 18, 'izin', NULL, 'Surat izin'),
(472, 57, 19, 'hadir', '2026-06-10 08:06:00', NULL),
(473, 57, 20, 'hadir', '2026-06-10 08:08:00', NULL),
(474, 57, 21, 'hadir', '2026-06-10 08:00:00', NULL),
(475, 57, 22, 'hadir', '2026-06-10 08:04:00', NULL),
(476, 58, 18, 'izin', NULL, 'Surat izin'),
(477, 58, 19, 'hadir', '2026-06-17 08:10:00', NULL),
(478, 58, 20, 'hadir', '2026-06-17 08:02:00', NULL),
(479, 58, 21, 'hadir', '2026-06-17 08:07:00', NULL),
(480, 58, 22, 'hadir', '2026-06-17 08:08:00', NULL),
(481, 59, 18, 'hadir', '2026-06-24 08:06:00', NULL),
(482, 59, 19, 'hadir', '2026-06-24 08:05:00', NULL),
(483, 59, 20, 'izin', NULL, 'Surat izin'),
(484, 59, 21, 'alpa', NULL, NULL),
(485, 59, 22, 'hadir', '2026-06-24 08:06:00', NULL),
(486, 60, 18, 'hadir', '2026-07-01 08:06:00', NULL),
(487, 60, 19, 'hadir', '2026-07-01 08:07:00', NULL),
(488, 60, 20, 'hadir', '2026-07-01 08:06:00', NULL),
(489, 60, 21, 'hadir', '2026-07-01 08:10:00', NULL),
(490, 60, 22, 'hadir', '2026-07-01 08:10:00', NULL),
(491, 61, 18, 'alpa', NULL, NULL),
(492, 61, 19, 'hadir', '2026-06-03 13:00:00', NULL),
(493, 61, 20, 'hadir', '2026-06-03 13:09:00', NULL),
(494, 61, 21, 'hadir', '2026-06-03 13:01:00', NULL),
(495, 61, 22, 'izin', NULL, 'Surat izin'),
(496, 62, 18, 'hadir', '2026-06-10 13:08:00', NULL),
(497, 62, 19, 'sakit', NULL, 'Surat sakit'),
(498, 62, 20, 'hadir', '2026-06-10 13:02:00', NULL),
(499, 62, 21, 'hadir', '2026-06-10 13:10:00', NULL),
(500, 62, 22, 'alpa', NULL, NULL),
(501, 63, 18, 'hadir', '2026-06-17 13:04:00', NULL),
(502, 63, 19, 'hadir', '2026-06-17 13:06:00', NULL),
(503, 63, 20, 'hadir', '2026-06-17 13:05:00', NULL),
(504, 63, 21, 'izin', NULL, 'Surat izin'),
(505, 63, 22, 'izin', NULL, 'Surat izin'),
(506, 64, 18, 'hadir', '2026-06-24 13:05:00', NULL),
(507, 64, 19, 'hadir', '2026-06-24 13:07:00', NULL),
(508, 64, 20, 'izin', NULL, 'Surat izin'),
(509, 64, 21, 'hadir', '2026-06-24 13:01:00', NULL),
(510, 64, 22, 'hadir', '2026-06-24 13:10:00', NULL),
(511, 65, 18, 'sakit', NULL, 'Surat sakit'),
(512, 65, 19, 'alpa', NULL, NULL),
(513, 65, 20, 'hadir', '2026-07-01 13:06:00', NULL),
(514, 65, 21, 'alpa', NULL, NULL),
(515, 65, 22, 'hadir', '2026-07-01 13:01:00', NULL),
(516, 66, 18, 'hadir', '2026-06-04 13:04:00', NULL),
(517, 66, 19, 'sakit', NULL, 'Surat sakit'),
(518, 66, 20, 'hadir', '2026-06-04 13:00:00', NULL),
(519, 66, 21, 'hadir', '2026-06-04 13:05:00', NULL),
(520, 66, 22, 'hadir', '2026-06-04 13:03:00', NULL),
(521, 67, 18, 'hadir', '2026-06-11 13:09:00', NULL),
(522, 67, 19, 'hadir', '2026-06-11 13:02:00', NULL),
(523, 67, 20, 'hadir', '2026-06-11 13:01:00', NULL),
(524, 67, 21, 'hadir', '2026-06-11 13:06:00', NULL),
(525, 67, 22, 'hadir', '2026-06-11 13:03:00', NULL),
(526, 68, 18, 'hadir', '2026-06-18 13:09:00', NULL),
(527, 68, 19, 'hadir', '2026-06-18 13:07:00', NULL),
(528, 68, 20, 'hadir', '2026-06-18 13:07:00', NULL),
(529, 68, 21, 'hadir', '2026-06-18 13:00:00', NULL),
(530, 68, 22, 'izin', NULL, 'Surat izin'),
(531, 69, 18, 'hadir', '2026-06-25 13:04:00', NULL),
(532, 69, 19, 'hadir', '2026-06-25 13:02:00', NULL),
(533, 69, 20, 'hadir', '2026-06-25 13:05:00', NULL),
(534, 69, 21, 'alpa', NULL, NULL),
(535, 69, 22, 'hadir', '2026-06-25 13:06:00', NULL),
(536, 70, 18, 'hadir', '2026-07-02 13:07:00', NULL),
(537, 70, 19, 'izin', NULL, 'Surat izin'),
(538, 70, 20, 'hadir', '2026-07-02 13:06:00', NULL),
(539, 70, 21, 'izin', NULL, 'Surat izin'),
(540, 70, 22, 'hadir', '2026-07-02 13:06:00', NULL),
(541, 71, 18, 'hadir', '2026-06-05 10:09:00', NULL),
(542, 71, 19, 'hadir', '2026-06-05 10:04:00', NULL),
(543, 71, 20, 'hadir', '2026-06-05 10:10:00', NULL),
(544, 71, 21, 'hadir', '2026-06-05 10:00:00', NULL),
(545, 71, 22, 'hadir', '2026-06-05 10:10:00', NULL),
(546, 72, 18, 'hadir', '2026-06-12 10:00:00', NULL),
(547, 72, 19, 'sakit', NULL, 'Surat sakit'),
(548, 72, 20, 'hadir', '2026-06-12 10:04:00', NULL),
(549, 72, 21, 'hadir', '2026-06-12 10:03:00', NULL),
(550, 72, 22, 'hadir', '2026-06-12 10:05:00', NULL),
(551, 73, 18, 'hadir', '2026-06-19 10:03:00', NULL),
(552, 73, 19, 'hadir', '2026-06-19 10:10:00', NULL),
(553, 73, 20, 'hadir', '2026-06-19 10:10:00', NULL),
(554, 73, 21, 'hadir', '2026-06-19 10:02:00', NULL),
(555, 73, 22, 'hadir', '2026-06-19 10:10:00', NULL),
(556, 74, 18, 'hadir', '2026-06-26 10:04:00', NULL),
(557, 74, 19, 'hadir', '2026-06-26 10:00:00', NULL),
(558, 74, 20, 'hadir', '2026-06-26 10:02:00', NULL),
(559, 74, 21, 'hadir', '2026-06-26 10:04:00', NULL),
(560, 74, 22, 'hadir', '2026-06-26 10:06:00', NULL),
(561, 76, 18, 'hadir', '2026-06-04 08:02:00', NULL),
(562, 76, 19, 'hadir', '2026-06-04 08:05:00', NULL),
(563, 76, 20, 'hadir', '2026-06-04 08:04:00', NULL),
(564, 76, 21, 'izin', NULL, 'Surat izin'),
(565, 76, 22, 'hadir', '2026-06-04 08:07:00', NULL),
(566, 77, 18, 'alpa', NULL, NULL),
(567, 77, 19, 'hadir', '2026-06-11 08:05:00', NULL),
(568, 77, 20, 'hadir', '2026-06-11 08:07:00', NULL),
(569, 77, 21, 'alpa', NULL, NULL),
(570, 77, 22, 'hadir', '2026-06-11 08:03:00', NULL),
(571, 78, 18, 'izin', NULL, 'Surat izin'),
(572, 78, 19, 'hadir', '2026-06-18 08:06:00', NULL),
(573, 78, 20, 'alpa', NULL, NULL),
(574, 78, 21, 'hadir', '2026-06-18 08:05:00', NULL),
(575, 78, 22, 'hadir', '2026-06-18 08:06:00', NULL),
(576, 79, 18, 'hadir', '2026-06-25 08:08:00', NULL),
(577, 79, 19, 'hadir', '2026-06-25 08:05:00', NULL),
(578, 79, 20, 'hadir', '2026-06-25 08:10:00', NULL),
(579, 79, 21, 'hadir', '2026-06-25 08:06:00', NULL),
(580, 79, 22, 'izin', NULL, 'Surat izin'),
(581, 80, 18, 'sakit', NULL, 'Surat sakit'),
(582, 80, 19, 'hadir', '2026-07-02 08:03:00', NULL),
(583, 80, 20, 'hadir', '2026-07-02 08:09:00', NULL),
(584, 80, 21, 'izin', NULL, 'Surat izin'),
(585, 80, 22, 'hadir', '2026-07-02 08:09:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `pertemuan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(200) NOT NULL,
  `instruksi` text DEFAULT NULL,
  `bobot` decimal(5,2) DEFAULT NULL,
  `format_berkas` varchar(50) DEFAULT NULL,
  `tipe` enum('individu','kelompok') NOT NULL DEFAULT 'individu',
  `skala_min` smallint(6) NOT NULL DEFAULT 0,
  `skala_max` smallint(6) NOT NULL DEFAULT 100,
  `deadline` datetime DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id`, `kelas_id`, `pertemuan_id`, `dibuat_oleh`, `judul`, `instruksi`, `bobot`, `format_berkas`, `tipe`, `skala_min`, `skala_max`, `deadline`, `is_published`, `created_at`) VALUES
(1, 1, 3, 2, 'Analisis Heuristik Aplikasi', 'Kerjakan tugas \"Analisis Heuristik Aplikasi\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(2, 1, 4, 2, 'Prototipe Antarmuka Figma', 'Kerjakan tugas \"Prototipe Antarmuka Figma\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(3, 2, 8, 8, 'Mini Project REST API', 'Kerjakan tugas \"Mini Project REST API\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(4, 2, 9, 8, 'Deploy Aplikasi Web', 'Kerjakan tugas \"Deploy Aplikasi Web\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(5, 3, 13, 6, 'Implementasi Algoritma Pencarian', 'Kerjakan tugas \"Implementasi Algoritma Pencarian\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(6, 3, 14, 6, 'Laporan Studi Kasus ML', 'Kerjakan tugas \"Laporan Studi Kasus ML\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(7, 4, 18, 7, 'Simulasi Routing', 'Kerjakan tugas \"Simulasi Routing\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(8, 4, 19, 7, 'Analisis Keamanan Jaringan', 'Kerjakan tugas \"Analisis Keamanan Jaringan\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(9, 5, 23, 3, 'Dokumen SRS', 'Kerjakan tugas \"Dokumen SRS\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(10, 5, 24, 3, 'Rencana Pengujian', 'Kerjakan tugas \"Rencana Pengujian\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(11, 6, 28, 8, 'Rancang Skema Terdistribusi', 'Kerjakan tugas \"Rancang Skema Terdistribusi\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(12, 6, 29, 8, 'Eksperimen Replikasi', 'Kerjakan tugas \"Eksperimen Replikasi\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(13, 7, 33, 9, 'Studi Kasus Kriptografi', 'Kerjakan tugas \"Studi Kasus Kriptografi\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(14, 7, 34, 9, 'Audit Keamanan Aplikasi', 'Kerjakan tugas \"Audit Keamanan Aplikasi\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(15, 8, 38, 9, 'Proposal Penelitian', 'Kerjakan tugas \"Proposal Penelitian\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(16, 8, 39, 9, 'Review Jurnal', 'Kerjakan tugas \"Review Jurnal\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(17, 9, 43, 2, 'Analisis Heuristik Aplikasi', 'Kerjakan tugas \"Analisis Heuristik Aplikasi\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(18, 9, 44, 2, 'Prototipe Antarmuka Figma', 'Kerjakan tugas \"Prototipe Antarmuka Figma\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(19, 10, 48, 8, 'Mini Project REST API', 'Kerjakan tugas \"Mini Project REST API\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(20, 10, 49, 8, 'Deploy Aplikasi Web', 'Kerjakan tugas \"Deploy Aplikasi Web\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(21, 11, 53, 6, 'Implementasi Algoritma Pencarian', 'Kerjakan tugas \"Implementasi Algoritma Pencarian\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(22, 11, 54, 6, 'Laporan Studi Kasus ML', 'Kerjakan tugas \"Laporan Studi Kasus ML\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(23, 12, 58, 7, 'Simulasi Routing', 'Kerjakan tugas \"Simulasi Routing\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(24, 12, 59, 7, 'Analisis Keamanan Jaringan', 'Kerjakan tugas \"Analisis Keamanan Jaringan\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(25, 13, 63, 3, 'Dokumen SRS', 'Kerjakan tugas \"Dokumen SRS\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(26, 13, 64, 3, 'Rencana Pengujian', 'Kerjakan tugas \"Rencana Pengujian\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(27, 14, 68, 9, 'Rancang Skema Terdistribusi', 'Kerjakan tugas \"Rancang Skema Terdistribusi\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(28, 14, 69, 9, 'Eksperimen Replikasi', 'Kerjakan tugas \"Eksperimen Replikasi\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(29, 15, 73, 9, 'Studi Kasus Kriptografi', 'Kerjakan tugas \"Studi Kasus Kriptografi\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(30, 15, 74, 9, 'Audit Keamanan Aplikasi', 'Kerjakan tugas \"Audit Keamanan Aplikasi\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00'),
(31, 16, 78, 6, 'Proposal Penelitian', 'Kerjakan tugas \"Proposal Penelitian\" sesuai rubrik. Kumpulkan dalam format PDF.', 15.00, 'pdf', 'individu', 0, 100, '2026-06-30 23:59:00', 1, '2026-05-25 09:00:00'),
(32, 16, 79, 6, 'Review Jurnal', 'Kerjakan tugas \"Review Jurnal\" sesuai rubrik. Kumpulkan dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2026-07-10 23:59:00', 1, '2026-05-25 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tugas_pengumpulan`
--

CREATE TABLE `tugas_pengumpulan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tugas_id` bigint(20) UNSIGNED NOT NULL,
  `mahasiswa_id` bigint(20) UNSIGNED NOT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `nama_berkas` varchar(200) DEFAULT NULL,
  `ukuran_kb` int(10) UNSIGNED DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `status` enum('belum','terkumpul','terlambat','dinilai') NOT NULL DEFAULT 'belum',
  `nilai` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `dinilai_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `dinilai_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tugas_pengumpulan`
--

INSERT INTO `tugas_pengumpulan` (`id`, `tugas_id`, `mahasiswa_id`, `file_url`, `nama_berkas`, `ukuran_kb`, `submitted_at`, `status`, `nilai`, `feedback`, `dinilai_oleh`, `dinilai_at`) VALUES
(1, 1, 4, 'uploads/tugas/t1_m4.pdf', 'tugas_1_4.pdf', 2051, '2026-06-24 20:00:00', 'dinilai', 71.58, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(2, 1, 5, 'uploads/tugas/t1_m5.pdf', 'tugas_1_5.pdf', 335, '2026-06-20 20:00:00', 'dinilai', 72.92, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(3, 1, 10, 'uploads/tugas/t1_m10.pdf', 'tugas_1_10.pdf', 548, '2026-06-23 20:00:00', 'dinilai', 82.32, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(4, 1, 12, 'uploads/tugas/t1_m12.pdf', 'tugas_1_12.pdf', 2362, '2026-06-26 20:00:00', 'dinilai', 81.34, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(5, 1, 13, 'uploads/tugas/t1_m13.pdf', 'tugas_1_13.pdf', 1849, '2026-06-21 20:00:00', 'dinilai', 88.16, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(6, 1, 14, 'uploads/tugas/t1_m14.pdf', 'tugas_1_14.pdf', 1821, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(7, 1, 16, 'uploads/tugas/t1_m16.pdf', 'tugas_1_16.pdf', 1039, '2026-06-27 20:00:00', 'dinilai', 87.26, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(8, 1, 17, 'uploads/tugas/t1_m17.pdf', 'tugas_1_17.pdf', 1635, '2026-06-21 20:00:00', 'dinilai', 75.90, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(9, 2, 5, 'uploads/tugas/t2_m5.pdf', 'tugas_2_5.pdf', 1619, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(10, 2, 10, 'uploads/tugas/t2_m10.pdf', 'tugas_2_10.pdf', 1280, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(11, 2, 11, 'uploads/tugas/t2_m11.pdf', 'tugas_2_11.pdf', 650, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(12, 2, 14, 'uploads/tugas/t2_m14.pdf', 'tugas_2_14.pdf', 1018, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(13, 2, 17, 'uploads/tugas/t2_m17.pdf', 'tugas_2_17.pdf', 1516, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(14, 3, 4, 'uploads/tugas/t3_m4.pdf', 'tugas_3_4.pdf', 2462, '2026-06-23 20:00:00', 'dinilai', 73.15, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(15, 3, 5, 'uploads/tugas/t3_m5.pdf', 'tugas_3_5.pdf', 998, '2026-06-23 20:00:00', 'dinilai', 89.13, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(16, 3, 10, 'uploads/tugas/t3_m10.pdf', 'tugas_3_10.pdf', 1104, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(17, 3, 11, 'uploads/tugas/t3_m11.pdf', 'tugas_3_11.pdf', 161, '2026-06-24 20:00:00', 'dinilai', 73.69, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(18, 3, 13, 'uploads/tugas/t3_m13.pdf', 'tugas_3_13.pdf', 1176, '2026-06-22 20:00:00', 'dinilai', 73.25, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(19, 3, 14, 'uploads/tugas/t3_m14.pdf', 'tugas_3_14.pdf', 689, '2026-06-20 20:00:00', 'dinilai', 91.66, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(20, 3, 15, 'uploads/tugas/t3_m15.pdf', 'tugas_3_15.pdf', 1476, '2026-06-20 20:00:00', 'dinilai', 89.71, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(21, 3, 16, 'uploads/tugas/t3_m16.pdf', 'tugas_3_16.pdf', 1874, '2026-06-28 20:00:00', 'dinilai', 71.31, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(22, 3, 17, 'uploads/tugas/t3_m17.pdf', 'tugas_3_17.pdf', 1986, '2026-06-25 20:00:00', 'dinilai', 71.59, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(23, 4, 5, 'uploads/tugas/t4_m5.pdf', 'tugas_4_5.pdf', 2213, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(24, 4, 10, 'uploads/tugas/t4_m10.pdf', 'tugas_4_10.pdf', 327, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(25, 4, 14, 'uploads/tugas/t4_m14.pdf', 'tugas_4_14.pdf', 277, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(26, 4, 15, 'uploads/tugas/t4_m15.pdf', 'tugas_4_15.pdf', 2111, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(27, 4, 17, 'uploads/tugas/t4_m17.pdf', 'tugas_4_17.pdf', 592, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(28, 5, 4, 'uploads/tugas/t5_m4.pdf', 'tugas_5_4.pdf', 451, '2026-06-21 20:00:00', 'dinilai', 92.74, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(29, 5, 5, 'uploads/tugas/t5_m5.pdf', 'tugas_5_5.pdf', 666, '2026-06-24 20:00:00', 'dinilai', 73.71, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(30, 5, 10, 'uploads/tugas/t5_m10.pdf', 'tugas_5_10.pdf', 1481, '2026-06-26 20:00:00', 'dinilai', 84.63, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(31, 5, 12, 'uploads/tugas/t5_m12.pdf', 'tugas_5_12.pdf', 1912, '2026-06-21 20:00:00', 'dinilai', 81.34, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(32, 5, 13, 'uploads/tugas/t5_m13.pdf', 'tugas_5_13.pdf', 618, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(33, 5, 15, 'uploads/tugas/t5_m15.pdf', 'tugas_5_15.pdf', 1030, '2026-06-26 20:00:00', 'dinilai', 89.22, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(34, 5, 16, 'uploads/tugas/t5_m16.pdf', 'tugas_5_16.pdf', 1538, '2026-06-27 20:00:00', 'dinilai', 75.71, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(35, 5, 17, 'uploads/tugas/t5_m17.pdf', 'tugas_5_17.pdf', 1430, '2026-06-26 20:00:00', 'dinilai', 88.24, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(36, 6, 4, 'uploads/tugas/t6_m4.pdf', 'tugas_6_4.pdf', 1194, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(37, 6, 5, 'uploads/tugas/t6_m5.pdf', 'tugas_6_5.pdf', 775, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(38, 6, 11, 'uploads/tugas/t6_m11.pdf', 'tugas_6_11.pdf', 523, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(39, 6, 13, 'uploads/tugas/t6_m13.pdf', 'tugas_6_13.pdf', 545, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(40, 6, 15, 'uploads/tugas/t6_m15.pdf', 'tugas_6_15.pdf', 682, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(41, 7, 4, 'uploads/tugas/t7_m4.pdf', 'tugas_7_4.pdf', 650, '2026-06-26 20:00:00', 'dinilai', 78.24, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(42, 7, 5, 'uploads/tugas/t7_m5.pdf', 'tugas_7_5.pdf', 1882, '2026-06-20 20:00:00', 'dinilai', 86.63, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(43, 7, 11, 'uploads/tugas/t7_m11.pdf', 'tugas_7_11.pdf', 2228, '2026-06-23 20:00:00', 'dinilai', 78.79, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(44, 7, 12, 'uploads/tugas/t7_m12.pdf', 'tugas_7_12.pdf', 593, '2026-06-25 20:00:00', 'dinilai', 82.05, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(45, 7, 13, 'uploads/tugas/t7_m13.pdf', 'tugas_7_13.pdf', 1655, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(46, 7, 14, 'uploads/tugas/t7_m14.pdf', 'tugas_7_14.pdf', 1076, '2026-06-26 20:00:00', 'dinilai', 76.96, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(47, 7, 15, 'uploads/tugas/t7_m15.pdf', 'tugas_7_15.pdf', 2430, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(48, 7, 16, 'uploads/tugas/t7_m16.pdf', 'tugas_7_16.pdf', 1245, '2026-06-20 20:00:00', 'dinilai', 93.23, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(49, 7, 17, 'uploads/tugas/t7_m17.pdf', 'tugas_7_17.pdf', 1415, '2026-06-25 20:00:00', 'dinilai', 87.57, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(50, 8, 4, 'uploads/tugas/t8_m4.pdf', 'tugas_8_4.pdf', 893, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(51, 8, 11, 'uploads/tugas/t8_m11.pdf', 'tugas_8_11.pdf', 731, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(52, 8, 14, 'uploads/tugas/t8_m14.pdf', 'tugas_8_14.pdf', 2322, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(53, 8, 15, 'uploads/tugas/t8_m15.pdf', 'tugas_8_15.pdf', 1869, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(54, 8, 16, 'uploads/tugas/t8_m16.pdf', 'tugas_8_16.pdf', 794, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(55, 8, 17, 'uploads/tugas/t8_m17.pdf', 'tugas_8_17.pdf', 1478, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(56, 9, 4, 'uploads/tugas/t9_m4.pdf', 'tugas_9_4.pdf', 2474, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(57, 9, 5, 'uploads/tugas/t9_m5.pdf', 'tugas_9_5.pdf', 787, '2026-06-22 20:00:00', 'dinilai', 92.08, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(58, 9, 10, 'uploads/tugas/t9_m10.pdf', 'tugas_9_10.pdf', 353, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(59, 9, 11, 'uploads/tugas/t9_m11.pdf', 'tugas_9_11.pdf', 1886, '2026-06-27 20:00:00', 'dinilai', 76.80, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(60, 9, 12, 'uploads/tugas/t9_m12.pdf', 'tugas_9_12.pdf', 1032, '2026-06-28 20:00:00', 'dinilai', 80.35, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(61, 9, 13, 'uploads/tugas/t9_m13.pdf', 'tugas_9_13.pdf', 1310, '2026-06-27 20:00:00', 'dinilai', 80.75, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(62, 9, 14, 'uploads/tugas/t9_m14.pdf', 'tugas_9_14.pdf', 1053, '2026-06-26 20:00:00', 'dinilai', 77.71, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(63, 9, 16, 'uploads/tugas/t9_m16.pdf', 'tugas_9_16.pdf', 1015, '2026-06-22 20:00:00', 'dinilai', 75.11, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(64, 9, 17, 'uploads/tugas/t9_m17.pdf', 'tugas_9_17.pdf', 1335, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(65, 10, 4, 'uploads/tugas/t10_m4.pdf', 'tugas_10_4.pdf', 181, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(66, 10, 5, 'uploads/tugas/t10_m5.pdf', 'tugas_10_5.pdf', 1913, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(67, 10, 10, 'uploads/tugas/t10_m10.pdf', 'tugas_10_10.pdf', 1707, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(68, 10, 12, 'uploads/tugas/t10_m12.pdf', 'tugas_10_12.pdf', 2438, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(69, 10, 15, 'uploads/tugas/t10_m15.pdf', 'tugas_10_15.pdf', 323, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(70, 10, 16, 'uploads/tugas/t10_m16.pdf', 'tugas_10_16.pdf', 2033, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(71, 11, 5, 'uploads/tugas/t11_m5.pdf', 'tugas_11_5.pdf', 1860, '2026-06-24 20:00:00', 'dinilai', 84.33, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(72, 11, 10, 'uploads/tugas/t11_m10.pdf', 'tugas_11_10.pdf', 1480, '2026-06-22 20:00:00', 'dinilai', 70.52, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(73, 11, 11, 'uploads/tugas/t11_m11.pdf', 'tugas_11_11.pdf', 2034, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(74, 11, 12, 'uploads/tugas/t11_m12.pdf', 'tugas_11_12.pdf', 1632, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(75, 11, 13, 'uploads/tugas/t11_m13.pdf', 'tugas_11_13.pdf', 1146, '2026-06-26 20:00:00', 'dinilai', 91.11, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(76, 11, 14, 'uploads/tugas/t11_m14.pdf', 'tugas_11_14.pdf', 1771, '2026-06-24 20:00:00', 'dinilai', 83.10, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(77, 11, 15, 'uploads/tugas/t11_m15.pdf', 'tugas_11_15.pdf', 1057, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(78, 11, 16, 'uploads/tugas/t11_m16.pdf', 'tugas_11_16.pdf', 2240, '2026-06-21 20:00:00', 'dinilai', 74.20, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(79, 11, 17, 'uploads/tugas/t11_m17.pdf', 'tugas_11_17.pdf', 1581, '2026-06-25 20:00:00', 'dinilai', 74.85, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(80, 12, 11, 'uploads/tugas/t12_m11.pdf', 'tugas_12_11.pdf', 749, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(81, 12, 12, 'uploads/tugas/t12_m12.pdf', 'tugas_12_12.pdf', 860, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(82, 12, 16, 'uploads/tugas/t12_m16.pdf', 'tugas_12_16.pdf', 2173, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(83, 12, 17, 'uploads/tugas/t12_m17.pdf', 'tugas_12_17.pdf', 2459, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(84, 13, 4, 'uploads/tugas/t13_m4.pdf', 'tugas_13_4.pdf', 1988, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(85, 13, 5, 'uploads/tugas/t13_m5.pdf', 'tugas_13_5.pdf', 1473, '2026-06-25 20:00:00', 'dinilai', 92.05, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(86, 13, 10, 'uploads/tugas/t13_m10.pdf', 'tugas_13_10.pdf', 1961, '2026-06-24 20:00:00', 'dinilai', 71.71, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(87, 13, 11, 'uploads/tugas/t13_m11.pdf', 'tugas_13_11.pdf', 380, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(88, 13, 12, 'uploads/tugas/t13_m12.pdf', 'tugas_13_12.pdf', 2041, '2026-06-27 20:00:00', 'dinilai', 71.85, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(89, 13, 13, 'uploads/tugas/t13_m13.pdf', 'tugas_13_13.pdf', 1325, '2026-06-21 20:00:00', 'dinilai', 79.22, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(90, 13, 14, 'uploads/tugas/t13_m14.pdf', 'tugas_13_14.pdf', 519, '2026-06-28 20:00:00', 'dinilai', 94.43, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(91, 13, 15, 'uploads/tugas/t13_m15.pdf', 'tugas_13_15.pdf', 318, '2026-06-27 20:00:00', 'dinilai', 84.51, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(92, 13, 17, 'uploads/tugas/t13_m17.pdf', 'tugas_13_17.pdf', 2098, '2026-06-28 20:00:00', 'dinilai', 74.71, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(93, 14, 4, 'uploads/tugas/t14_m4.pdf', 'tugas_14_4.pdf', 403, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(94, 14, 5, 'uploads/tugas/t14_m5.pdf', 'tugas_14_5.pdf', 1556, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(95, 14, 11, 'uploads/tugas/t14_m11.pdf', 'tugas_14_11.pdf', 856, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(96, 14, 12, 'uploads/tugas/t14_m12.pdf', 'tugas_14_12.pdf', 1943, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(97, 14, 16, 'uploads/tugas/t14_m16.pdf', 'tugas_14_16.pdf', 1308, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(98, 14, 17, 'uploads/tugas/t14_m17.pdf', 'tugas_14_17.pdf', 1535, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(99, 15, 4, 'uploads/tugas/t15_m4.pdf', 'tugas_15_4.pdf', 1520, '2026-06-21 20:00:00', 'dinilai', 71.31, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(100, 15, 5, 'uploads/tugas/t15_m5.pdf', 'tugas_15_5.pdf', 1733, '2026-06-24 20:00:00', 'dinilai', 83.95, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(101, 15, 10, 'uploads/tugas/t15_m10.pdf', 'tugas_15_10.pdf', 765, '2026-06-25 20:00:00', 'dinilai', 91.29, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(102, 15, 11, 'uploads/tugas/t15_m11.pdf', 'tugas_15_11.pdf', 1582, '2026-06-24 20:00:00', 'dinilai', 86.59, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(103, 15, 13, 'uploads/tugas/t15_m13.pdf', 'tugas_15_13.pdf', 497, '2026-06-24 20:00:00', 'dinilai', 79.80, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(104, 15, 14, 'uploads/tugas/t15_m14.pdf', 'tugas_15_14.pdf', 1495, '2026-06-22 20:00:00', 'dinilai', 86.09, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(105, 15, 15, 'uploads/tugas/t15_m15.pdf', 'tugas_15_15.pdf', 2306, '2026-06-21 20:00:00', 'dinilai', 90.72, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(106, 15, 16, 'uploads/tugas/t15_m16.pdf', 'tugas_15_16.pdf', 1632, '2026-06-20 20:00:00', 'dinilai', 80.59, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(107, 15, 17, 'uploads/tugas/t15_m17.pdf', 'tugas_15_17.pdf', 1027, '2026-06-25 20:00:00', 'dinilai', 74.51, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(108, 16, 5, 'uploads/tugas/t16_m5.pdf', 'tugas_16_5.pdf', 1077, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(109, 16, 11, 'uploads/tugas/t16_m11.pdf', 'tugas_16_11.pdf', 1361, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(110, 16, 13, 'uploads/tugas/t16_m13.pdf', 'tugas_16_13.pdf', 2360, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(111, 16, 16, 'uploads/tugas/t16_m16.pdf', 'tugas_16_16.pdf', 1529, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(112, 17, 18, 'uploads/tugas/t17_m18.pdf', 'tugas_17_18.pdf', 781, '2026-06-22 20:00:00', 'dinilai', 84.93, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(113, 17, 19, 'uploads/tugas/t17_m19.pdf', 'tugas_17_19.pdf', 828, '2026-06-27 20:00:00', 'dinilai', 87.32, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(114, 17, 20, 'uploads/tugas/t17_m20.pdf', 'tugas_17_20.pdf', 1122, '2026-06-27 20:00:00', 'dinilai', 79.11, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(115, 17, 21, 'uploads/tugas/t17_m21.pdf', 'tugas_17_21.pdf', 1988, '2026-06-23 20:00:00', 'dinilai', 88.81, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(116, 17, 22, 'uploads/tugas/t17_m22.pdf', 'tugas_17_22.pdf', 2071, '2026-06-23 20:00:00', 'dinilai', 77.74, 'Kerja bagus, perhatikan detail analisis.', 2, '2026-06-29 10:00:00'),
(117, 18, 18, 'uploads/tugas/t18_m18.pdf', 'tugas_18_18.pdf', 2486, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(118, 18, 20, 'uploads/tugas/t18_m20.pdf', 'tugas_18_20.pdf', 1304, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(119, 19, 18, 'uploads/tugas/t19_m18.pdf', 'tugas_19_18.pdf', 967, '2026-06-22 20:00:00', 'dinilai', 74.05, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(120, 19, 20, 'uploads/tugas/t19_m20.pdf', 'tugas_19_20.pdf', 1670, '2026-06-28 20:00:00', 'dinilai', 82.01, 'Kerja bagus, perhatikan detail analisis.', 8, '2026-06-29 10:00:00'),
(121, 19, 22, 'uploads/tugas/t19_m22.pdf', 'tugas_19_22.pdf', 2263, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(122, 20, 19, 'uploads/tugas/t20_m19.pdf', 'tugas_20_19.pdf', 806, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(123, 20, 20, 'uploads/tugas/t20_m20.pdf', 'tugas_20_20.pdf', 2252, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(124, 20, 21, 'uploads/tugas/t20_m21.pdf', 'tugas_20_21.pdf', 1941, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(125, 20, 22, 'uploads/tugas/t20_m22.pdf', 'tugas_20_22.pdf', 1059, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(126, 21, 18, 'uploads/tugas/t21_m18.pdf', 'tugas_21_18.pdf', 1581, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(127, 21, 20, 'uploads/tugas/t21_m20.pdf', 'tugas_21_20.pdf', 1681, '2026-06-23 20:00:00', 'dinilai', 79.91, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(128, 21, 21, 'uploads/tugas/t21_m21.pdf', 'tugas_21_21.pdf', 1069, '2026-06-20 20:00:00', 'dinilai', 72.04, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(129, 21, 22, 'uploads/tugas/t21_m22.pdf', 'tugas_21_22.pdf', 1523, '2026-06-22 20:00:00', 'dinilai', 72.48, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(130, 22, 18, 'uploads/tugas/t22_m18.pdf', 'tugas_22_18.pdf', 1325, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(131, 22, 20, 'uploads/tugas/t22_m20.pdf', 'tugas_22_20.pdf', 718, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(132, 22, 22, 'uploads/tugas/t22_m22.pdf', 'tugas_22_22.pdf', 171, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(133, 23, 19, 'uploads/tugas/t23_m19.pdf', 'tugas_23_19.pdf', 762, '2026-06-28 20:00:00', 'dinilai', 75.39, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(134, 23, 21, 'uploads/tugas/t23_m21.pdf', 'tugas_23_21.pdf', 1330, '2026-06-23 20:00:00', 'dinilai', 80.58, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(135, 23, 22, 'uploads/tugas/t23_m22.pdf', 'tugas_23_22.pdf', 1869, '2026-06-27 20:00:00', 'dinilai', 71.19, 'Kerja bagus, perhatikan detail analisis.', 7, '2026-06-29 10:00:00'),
(136, 24, 18, 'uploads/tugas/t24_m18.pdf', 'tugas_24_18.pdf', 2197, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(137, 24, 20, 'uploads/tugas/t24_m20.pdf', 'tugas_24_20.pdf', 2260, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(138, 25, 18, 'uploads/tugas/t25_m18.pdf', 'tugas_25_18.pdf', 1595, '2026-06-23 20:00:00', 'dinilai', 70.04, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(139, 25, 19, 'uploads/tugas/t25_m19.pdf', 'tugas_25_19.pdf', 500, '2026-06-28 20:00:00', 'dinilai', 74.68, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(140, 25, 21, 'uploads/tugas/t25_m21.pdf', 'tugas_25_21.pdf', 2228, '2026-06-28 20:00:00', 'dinilai', 83.15, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(141, 25, 22, 'uploads/tugas/t25_m22.pdf', 'tugas_25_22.pdf', 2075, '2026-06-20 20:00:00', 'dinilai', 79.76, 'Kerja bagus, perhatikan detail analisis.', 3, '2026-06-29 10:00:00'),
(142, 26, 20, 'uploads/tugas/t26_m20.pdf', 'tugas_26_20.pdf', 216, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(143, 26, 21, 'uploads/tugas/t26_m21.pdf', 'tugas_26_21.pdf', 426, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(144, 26, 22, 'uploads/tugas/t26_m22.pdf', 'tugas_26_22.pdf', 574, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(145, 27, 18, 'uploads/tugas/t27_m18.pdf', 'tugas_27_18.pdf', 1511, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(146, 27, 19, 'uploads/tugas/t27_m19.pdf', 'tugas_27_19.pdf', 1536, '2026-06-22 20:00:00', 'dinilai', 78.81, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(147, 27, 20, 'uploads/tugas/t27_m20.pdf', 'tugas_27_20.pdf', 2053, '2026-07-01 22:30:00', 'terlambat', NULL, NULL, NULL, NULL),
(148, 27, 22, 'uploads/tugas/t27_m22.pdf', 'tugas_27_22.pdf', 702, '2026-06-21 20:00:00', 'dinilai', 74.56, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(149, 28, 20, 'uploads/tugas/t28_m20.pdf', 'tugas_28_20.pdf', 975, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(150, 28, 21, 'uploads/tugas/t28_m21.pdf', 'tugas_28_21.pdf', 967, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(151, 29, 18, 'uploads/tugas/t29_m18.pdf', 'tugas_29_18.pdf', 1781, '2026-06-28 20:00:00', 'dinilai', 77.75, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(152, 29, 19, 'uploads/tugas/t29_m19.pdf', 'tugas_29_19.pdf', 932, '2026-06-24 20:00:00', 'dinilai', 70.92, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(153, 29, 20, 'uploads/tugas/t29_m20.pdf', 'tugas_29_20.pdf', 1509, '2026-06-24 20:00:00', 'dinilai', 89.52, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(154, 29, 21, 'uploads/tugas/t29_m21.pdf', 'tugas_29_21.pdf', 1788, '2026-06-27 20:00:00', 'dinilai', 79.20, 'Kerja bagus, perhatikan detail analisis.', 9, '2026-06-29 10:00:00'),
(155, 30, 18, 'uploads/tugas/t30_m18.pdf', 'tugas_30_18.pdf', 915, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(156, 30, 19, 'uploads/tugas/t30_m19.pdf', 'tugas_30_19.pdf', 2187, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(157, 30, 20, 'uploads/tugas/t30_m20.pdf', 'tugas_30_20.pdf', 2276, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(158, 30, 21, 'uploads/tugas/t30_m21.pdf', 'tugas_30_21.pdf', 488, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL),
(159, 31, 18, 'uploads/tugas/t31_m18.pdf', 'tugas_31_18.pdf', 889, '2026-06-28 20:00:00', 'dinilai', 85.06, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(160, 31, 19, 'uploads/tugas/t31_m19.pdf', 'tugas_31_19.pdf', 1493, '2026-06-24 20:00:00', 'dinilai', 72.56, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(161, 31, 20, 'uploads/tugas/t31_m20.pdf', 'tugas_31_20.pdf', 1895, '2026-06-22 20:00:00', 'dinilai', 85.07, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(162, 31, 21, 'uploads/tugas/t31_m21.pdf', 'tugas_31_21.pdf', 323, '2026-06-25 20:00:00', 'dinilai', 78.79, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(163, 31, 22, 'uploads/tugas/t31_m22.pdf', 'tugas_31_22.pdf', 384, '2026-06-21 20:00:00', 'dinilai', 80.87, 'Kerja bagus, perhatikan detail analisis.', 6, '2026-06-29 10:00:00'),
(164, 32, 19, 'uploads/tugas/t32_m19.pdf', 'tugas_32_19.pdf', 2251, '2026-07-02 19:00:00', 'terkumpul', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(150) NOT NULL,
  `username` varchar(60) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('mahasiswa','dosen','admin') NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `foto_url` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` datetime DEFAULT NULL,
  `password_changed_at` datetime DEFAULT NULL,
  `failed_login_attempts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_secret` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `password_hash`, `role`, `nama_lengkap`, `foto_url`, `no_telepon`, `is_active`, `email_verified_at`, `password_changed_at`, `failed_login_attempts`, `locked_until`, `two_factor_enabled`, `two_factor_secret`, `remember_token`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`) VALUES
(1, 'admin@univ.ac.id', 'admin', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'admin', 'Administrator', NULL, '081234560001', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, '2026-07-03 23:38:48', NULL, '2026-01-05 08:00:00', '2026-07-03 23:38:48'),
(2, 'septia@univ.ac.id', 'septia', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'dosen', 'Septia Wati, M.Kom', NULL, '081234560002', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(3, 'budi@univ.ac.id', 'budi', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'dosen', 'Budi Widodo, M.T', NULL, '081234560003', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, '2026-07-03 22:14:34', NULL, '2026-01-05 08:00:00', '2026-07-03 22:14:34'),
(4, 'felix@univ.ac.id', 'felix', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Felix Gunawan', NULL, '081234560004', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(5, 'andi@univ.ac.id', 'andi', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Andi Pratama', NULL, '081234560005', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 1, NULL, NULL, '2026-07-03 17:55:44', NULL, '2026-01-05 08:00:00', '2026-07-03 17:55:44'),
(6, 'ahmad@univ.ac.id', 'ahmad', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'dosen', 'Ahmad Fauzi, M.Kom', NULL, '081234560006', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(7, 'rina@univ.ac.id', 'rina', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'dosen', 'Rina Marlina, M.T', NULL, '081234560007', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(8, 'hendra@univ.ac.id', 'hendra', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'dosen', 'Hendra Saputra, M.Kom', NULL, '081234560008', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(9, 'dewi@univ.ac.id', 'dewi', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'dosen', 'Dewi Anggraini, M.Cs', NULL, '081234560009', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(10, 'putri10@student.univ.ac.id', 'putri10', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Putri Lestari', NULL, '081234560010', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(11, 'rizky11@student.univ.ac.id', 'rizky11', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Rizky Ramadhan', NULL, '081234560011', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, '2026-07-03 15:40:55', NULL, '2026-01-05 08:00:00', '2026-07-03 16:40:23'),
(12, 'siti12@student.univ.ac.id', 'siti12', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Siti Nurhaliza', NULL, '081234560012', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(13, 'dimas13@student.univ.ac.id', 'dimas13', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Dimas Prasetyo', NULL, '081234560013', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(14, 'ayu14@student.univ.ac.id', 'ayu14', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Ayu Wulandari', NULL, '081234560014', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(15, 'fajar15@student.univ.ac.id', 'fajar15', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Fajar Nugroho', NULL, '081234560015', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(16, 'intan16@student.univ.ac.id', 'intan16', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Intan Permata', NULL, '081234560016', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(17, 'bayu17@student.univ.ac.id', 'bayu17', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Bayu Aji', NULL, '081234560017', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(18, 'nabila18@student.univ.ac.id', 'nabila18', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Nabila Zahra', NULL, '081234560018', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(19, 'reza19@student.univ.ac.id', 'reza19', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Reza Fahlevi', NULL, '081234560019', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(20, 'melati20@student.univ.ac.id', 'melati20', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Melati Kusuma', NULL, '081234560020', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(21, 'yoga21@student.univ.ac.id', 'yoga21', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Yoga Pratama', NULL, '081234560021', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00'),
(22, 'salsabila22@student.univ.ac.id', 'salsabila22', '$2y$10$m4spRdnHNhGkzMWOvnDHFeAl9h8R0jDLZhbpocQ8XWxxHH6cU/KOu', 'mahasiswa', 'Salsabila Putri', NULL, '081234560022', 1, '2026-01-05 08:00:00', '2026-01-05 08:00:00', 0, NULL, 0, NULL, NULL, NULL, NULL, '2026-01-05 08:00:00', '2026-01-05 08:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth_sessions`
--
ALTER TABLE `auth_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_session_user` (`user_id`),
  ADD KEY `idx_session_exp` (`expires_at`);

--
-- Indexes for table `dosen_profiles`
--
ALTER TABLE `dosen_profiles`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `nidn` (`nidn`);

--
-- Indexes for table `forum_balasan`
--
ALTER TABLE `forum_balasan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fb_topik` (`topik_id`),
  ADD KEY `fk_fb_parent` (`parent_id`),
  ADD KEY `fk_fb_user` (`dibuat_oleh`);

--
-- Indexes for table `forum_topik`
--
ALTER TABLE `forum_topik`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ft_kelas` (`kelas_id`),
  ADD KEY `fk_ft_pertemuan` (`pertemuan_id`),
  ADD KEY `fk_ft_user` (`dibuat_oleh`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kelas_mk` (`mata_kuliah_id`),
  ADD KEY `fk_kelas_dosen` (`dosen_id`),
  ADD KEY `idx_kelas_periode` (`tahun_ajaran`,`semester`);

--
-- Indexes for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_kelas_mhs` (`kelas_id`,`mahasiswa_id`),
  ADD KEY `fk_km_mhs` (`mahasiswa_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attempt_ip` (`ip_address`,`attempted_at`),
  ADD KEY `fk_attempt_user` (`user_id`);

--
-- Indexes for table `mahasiswa_profiles`
--
ALTER TABLE `mahasiswa_profiles`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_materi_pertemuan` (`pertemuan_id`),
  ADD KEY `fk_materi_uploader` (`uploaded_by`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notif_user_read` (`user_id`,`is_read`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reset_user` (`user_id`);

--
-- Indexes for table `pertemuan`
--
ALTER TABLE `pertemuan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_kelas_urutan` (`kelas_id`,`urutan`);

--
-- Indexes for table `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_presensi` (`pertemuan_id`,`mahasiswa_id`),
  ADD KEY `fk_presensi_mhs` (`mahasiswa_id`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tugas_kelas` (`kelas_id`),
  ADD KEY `fk_tugas_pertemuan` (`pertemuan_id`),
  ADD KEY `fk_tugas_dosen` (`dibuat_oleh`);

--
-- Indexes for table `tugas_pengumpulan`
--
ALTER TABLE `tugas_pengumpulan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tugas_mhs` (`tugas_id`,`mahasiswa_id`),
  ADD KEY `fk_tp_mhs` (`mahasiswa_id`),
  ADD KEY `fk_tp_penilai` (`dinilai_oleh`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth_sessions`
--
ALTER TABLE `auth_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forum_balasan`
--
ALTER TABLE `forum_balasan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `forum_topik`
--
ALTER TABLE `forum_topik`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pertemuan`
--
ALTER TABLE `pertemuan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `presensi`
--
ALTER TABLE `presensi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=586;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tugas_pengumpulan`
--
ALTER TABLE `tugas_pengumpulan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auth_sessions`
--
ALTER TABLE `auth_sessions`
  ADD CONSTRAINT `fk_session_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dosen_profiles`
--
ALTER TABLE `dosen_profiles`
  ADD CONSTRAINT `fk_dsn_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `forum_balasan`
--
ALTER TABLE `forum_balasan`
  ADD CONSTRAINT `fk_fb_parent` FOREIGN KEY (`parent_id`) REFERENCES `forum_balasan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fb_topik` FOREIGN KEY (`topik_id`) REFERENCES `forum_topik` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fb_user` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`);

--
-- Constraints for table `forum_topik`
--
ALTER TABLE `forum_topik`
  ADD CONSTRAINT `fk_ft_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ft_pertemuan` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ft_user` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`);

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `fk_kelas_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_kelas_mk` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliah` (`id`);

--
-- Constraints for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  ADD CONSTRAINT `fk_km_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_km_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD CONSTRAINT `fk_attempt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `mahasiswa_profiles`
--
ALTER TABLE `mahasiswa_profiles`
  ADD CONSTRAINT `fk_mhs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `fk_materi_pertemuan` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_materi_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_reset_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pertemuan`
--
ALTER TABLE `pertemuan`
  ADD CONSTRAINT `fk_pertemuan_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `presensi`
--
ALTER TABLE `presensi`
  ADD CONSTRAINT `fk_presensi_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_presensi_pertemuan` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `fk_tugas_dosen` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_tugas_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tugas_pertemuan` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tugas_pengumpulan`
--
ALTER TABLE `tugas_pengumpulan`
  ADD CONSTRAINT `fk_tp_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tp_penilai` FOREIGN KEY (`dinilai_oleh`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_tp_tugas` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
