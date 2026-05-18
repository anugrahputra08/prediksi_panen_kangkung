-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Bulan Mei 2026 pada 08.27
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wisatawan_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `prediksi_wisatawan`
--

CREATE TABLE `prediksi_wisatawan` (
  `id` int(11) NOT NULL,
  `nama_tempat` varchar(100) NOT NULL,
  `bulan` varchar(50) NOT NULL,
  `jumlah_pengunjung` int(11) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `persentase` float NOT NULL,
  `status_prediksi` int(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `prediksi_wisatawan`
--

INSERT INTO `prediksi_wisatawan` (`id`, `nama_tempat`, `bulan`, `jumlah_pengunjung`, `kapasitas`, `persentase`, `status_prediksi`, `created_at`) VALUES
(2, 'malioboro', 'Januari', 2500, 50, 5000, 0, '2026-05-18 06:00:17'),
(3, 'malioboro', 'Februari', 1000, 50, 2000, 0, '2026-05-18 06:00:48'),
(5, 'malioboro', 'Maret', 5400, 50, 10800, 0, '2026-05-18 06:06:11');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `prediksi_wisatawan`
--
ALTER TABLE `prediksi_wisatawan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `prediksi_wisatawan`
--
ALTER TABLE `prediksi_wisatawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
