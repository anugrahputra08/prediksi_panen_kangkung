-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Bulan Mei 2026 pada 08.57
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
-- Database: `hidroponik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `actual_harvests`
--

CREATE TABLE `actual_harvests` (
  `id` int(11) NOT NULL,
  `prediction_id` int(11) DEFAULT NULL COMMENT 'ID prediksi terkait (jika ada)',
  `actual_yield` decimal(5,2) NOT NULL COMMENT 'Hasil panen aktual dalam kg/m²',
  `harvest_date` date NOT NULL COMMENT 'Tanggal panen',
  `notes` text DEFAULT NULL COMMENT 'Catatan panen'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `growth_parameters`
--

CREATE TABLE `growth_parameters` (
  `id` int(11) NOT NULL,
  `parameter_name` varchar(50) NOT NULL COMMENT 'Nama parameter',
  `optimal_min` decimal(6,2) NOT NULL COMMENT 'Nilai minimal optimal',
  `optimal_max` decimal(6,2) NOT NULL COMMENT 'Nilai maksimal optimal',
  `unit` varchar(20) NOT NULL COMMENT 'Satuan pengukuran',
  `description` text DEFAULT NULL COMMENT 'Deskripsi parameter'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `plant_batches`
--

CREATE TABLE `plant_batches` (
  `id` int(11) NOT NULL,
  `batch_name` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `expected_harvest_date` date DEFAULT NULL,
  `status` enum('growing','harvested','failed') NOT NULL DEFAULT 'growing',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `predictions`
--

CREATE TABLE `predictions` (
  `id` int(11) NOT NULL,
  `ph` decimal(3,1) NOT NULL COMMENT 'Tingkat keasaman air',
  `nutrient` decimal(6,1) NOT NULL COMMENT 'Konsentrasi nutrisi dalam ppm',
  `temperature` decimal(4,1) NOT NULL COMMENT 'Suhu lingkungan dalam °C',
  `humidity` decimal(4,1) NOT NULL COMMENT 'Kelembaban relatif dalam %',
  `light` int(11) NOT NULL COMMENT 'Intensitas cahaya dalam lux',
  `plant_age` int(11) NOT NULL COMMENT 'Usia tanaman dalam hari',
  `predicted_yield` decimal(5,2) NOT NULL COMMENT 'Hasil prediksi panen dalam kg/m²',
  `prediction_date` datetime NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL COMMENT 'Catatan tambahan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `predictions`
--

INSERT INTO `predictions` (`id`, `ph`, `nutrient`, `temperature`, `humidity`, `light`, `plant_age`, `predicted_yield`, `prediction_date`, `notes`) VALUES
(1, 6.5, 1200.0, 25.0, 70.0, 15000, 21, 1.75, '2025-05-12 13:10:39', NULL),
(2, 6.5, 1200.0, 25.0, 70.0, 15000, 2130, 2.50, '2025-05-12 13:10:59', NULL),
(3, 6.0, 1250.0, 26.0, 69.0, 15400, 24, 1.42, '2025-05-12 18:12:22', NULL),
(4, 6.6, 1200.0, 25.0, 75.0, 15000, 26, 2.21, '2025-05-17 18:29:00', NULL),
(5, 6.5, 1250.0, 25.0, 70.0, 16000, 27, 2.50, '2025-05-17 18:30:00', NULL),
(6, 6.5, 1200.0, 25.0, 70.0, 15000, 28, 2.33, '2025-05-22 10:30:09', NULL),
(7, 6.5, 1200.0, 25.0, 70.0, 15000, 21, 1.75, '2026-05-18 10:28:13', NULL),
(8, 6.0, 1400.0, 27.0, 75.0, 15500, 27, 1.74, '2026-05-18 11:02:00', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `recommendations`
--

CREATE TABLE `recommendations` (
  `id` int(11) NOT NULL,
  `parameter_id` int(11) NOT NULL COMMENT 'ID parameter terkait',
  `condition_type` enum('low','high','normal') NOT NULL COMMENT 'Kondisi parameter',
  `recommendation_text` text NOT NULL COMMENT 'Teks rekomendasi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sensor_data`
--

CREATE TABLE `sensor_data` (
  `id` int(11) NOT NULL,
  `sensor_type` varchar(50) NOT NULL COMMENT 'Jenis sensor',
  `value` decimal(8,2) NOT NULL COMMENT 'Nilai pembacaan sensor',
  `reading_time` datetime NOT NULL DEFAULT current_timestamp(),
  `location` varchar(100) DEFAULT NULL COMMENT 'Lokasi sensor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Password hash',
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `actual_harvests`
--
ALTER TABLE `actual_harvests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prediction_id` (`prediction_id`);

--
-- Indeks untuk tabel `growth_parameters`
--
ALTER TABLE `growth_parameters`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `plant_batches`
--
ALTER TABLE `plant_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `predictions`
--
ALTER TABLE `predictions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `recommendations`
--
ALTER TABLE `recommendations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parameter_id` (`parameter_id`);

--
-- Indeks untuk tabel `sensor_data`
--
ALTER TABLE `sensor_data`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `actual_harvests`
--
ALTER TABLE `actual_harvests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `growth_parameters`
--
ALTER TABLE `growth_parameters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `plant_batches`
--
ALTER TABLE `plant_batches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `predictions`
--
ALTER TABLE `predictions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `recommendations`
--
ALTER TABLE `recommendations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `sensor_data`
--
ALTER TABLE `sensor_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `actual_harvests`
--
ALTER TABLE `actual_harvests`
  ADD CONSTRAINT `actual_harvests_ibfk_1` FOREIGN KEY (`prediction_id`) REFERENCES `predictions` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `recommendations`
--
ALTER TABLE `recommendations`
  ADD CONSTRAINT `recommendations_ibfk_1` FOREIGN KEY (`parameter_id`) REFERENCES `growth_parameters` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
