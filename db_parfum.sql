-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 11, 2026 at 04:42 AM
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
-- Database: `db_parfum`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_favorit`
--

CREATE TABLE `tb_favorit` (
  `id_favorit` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_parfum` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_favorit`
--

INSERT INTO `tb_favorit` (`id_favorit`, `id_user`, `id_parfum`, `created_at`) VALUES
(12, 26, 5, '2026-01-11 03:06:09');

-- --------------------------------------------------------

--
-- Table structure for table `tb_parfum`
--

CREATE TABLE `tb_parfum` (
  `id_parfum` int(11) NOT NULL,
  `kode_produk` varchar(20) DEFAULT NULL,
  `nama_parfum` varchar(100) DEFAULT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `kategori` varchar(20) DEFAULT NULL,
  `aroma` varchar(30) DEFAULT NULL,
  `volume` int(11) DEFAULT NULL,
  `harga_modal` int(11) DEFAULT NULL,
  `harga_jual` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `top_notes` text DEFAULT NULL,
  `middle_notes` text DEFAULT NULL,
  `base_notes` text DEFAULT NULL,
  `concentration` varchar(50) DEFAULT NULL,
  `longevity` varchar(50) DEFAULT NULL,
  `sillage` varchar(50) DEFAULT NULL,
  `season` varchar(50) DEFAULT NULL,
  `gender` enum('Male','Female','Unisex') DEFAULT 'Unisex',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `best_season` varchar(50) DEFAULT 'All Season'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_parfum`
--

INSERT INTO `tb_parfum` (`id_parfum`, `kode_produk`, `nama_parfum`, `brand`, `kategori`, `aroma`, `volume`, `harga_modal`, `harga_jual`, `stok`, `deskripsi`, `gambar`, `top_notes`, `middle_notes`, `base_notes`, `concentration`, `longevity`, `sillage`, `season`, `gender`, `status`, `created_at`, `updated_at`, `best_season`) VALUES
(4, '5', 'zimbabwe', 'keren', 'Fresh', 'vannila, rose, oud', 50, 100000, 200000, 10, 'cobain dulu', '1768061818_parfum-11.jpg', NULL, NULL, NULL, 'Eau de Parfum', '6-8 jam', 'Moderate', NULL, 'Male', 'aktif', '2026-01-10 16:16:58', NULL, 'All Season'),
(5, '6', 'jamaika', 'tes', 'Fresh', 'vannila, rose, oud', 50, 500000, 700000, 20, 'wangi', '1768098320_parfum-4.jpg', NULL, NULL, NULL, 'Eau de Parfum', '6-8 jam', 'Strong', NULL, 'Female', 'aktif', '2026-01-11 02:25:20', NULL, 'All Season'),
(6, '7', 'konoha', 'testing', 'Fresh', 'vannila, rose, oud', 50, 400000, 650000, 30, 'good', '1768099586_parfum-17.jpg', NULL, NULL, NULL, 'Eau de Parfum', '6-8 jam', 'Intimate', NULL, 'Unisex', 'aktif', '2026-01-11 02:46:26', NULL, 'All Season');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_bayar` int(11) DEFAULT NULL,
  `alamat_pengiriman` text DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `kurir` varchar(50) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status_order` varchar(50) DEFAULT 'Menunggu Pembayaran',
  `estimasi_tiba` date DEFAULT NULL,
  `tanggal_transaksi` datetime DEFAULT current_timestamp(),
  `bukti_pembayaran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','staff','member') NOT NULL,
  `no_telp` bigint(15) NOT NULL,
  `jk` enum('L','P') DEFAULT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_user`, `email`, `gambar`, `username`, `password`, `role`, `no_telp`, `jk`, `alamat`) VALUES
(1, 'Taufik Ridho', '', NULL, 'taufik', '76868b011b66684d4a91d4ef7e1a2651', 'admin', 81316974235, NULL, ''),
(8, 'ervan', '', NULL, 'ervan', 'ervan1', 'admin', 32234321, NULL, ''),
(9, 'ervan', '', NULL, 'ginzanervan', 'ervan1234', 'staff', 81316955455, NULL, ''),
(18, 'Muhammad Ervan Farabi', '', NULL, 'ervanfarabi', '5282ac28815dcfc764a1622f5a1c337a', 'admin', 81316955455, NULL, ''),
(19, 'Arif Muhammad', 'jaroot@gmail.com', '', 'Arif', '719a280daab0ed332e7b87ddf2827c47', 'admin', 82124424222, NULL, ''),
(20, 'Nadya Wulandari', '', NULL, 'Nadya', '5282ac28815dcfc764a1622f5a1c337a', 'staff', 83132657653, NULL, ''),
(21, 'Devira Ananda Khasikin', '', NULL, 'Devira', '68d88b533d264584486ba5840bcb724e', 'staff', 81715749370, NULL, ''),
(22, 'Rizki', '', NULL, 'rizki', '9592638716b04b52fe6e041429822a79', 'staff', 8234671, NULL, ''),
(26, 'aldi kunyuk', 'aldi123@gmail.com', NULL, 'aldiwaria', 'daf036f7f77e11a342e9520ff8fc256d', 'member', 81111111111, 'L', 'jl.tambun bekasi no 14'),
(27, 'jarot', 'jaroot1@gmail.com', NULL, 'jarot', '61fb489b85b2b26c98008a57056c267c', 'member', 821244242221, NULL, ''),
(28, 'nur', 'nurlismawati0021@gmail.com', NULL, 'nurlis', '2d62f211d8115696568fb73f6fa24468', 'member', 82124424333, NULL, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_favorit`
--
ALTER TABLE `tb_favorit`
  ADD PRIMARY KEY (`id_favorit`),
  ADD KEY `id_parfum` (`id_parfum`);

--
-- Indexes for table `tb_parfum`
--
ALTER TABLE `tb_parfum`
  ADD PRIMARY KEY (`id_parfum`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_favorit`
--
ALTER TABLE `tb_favorit`
  MODIFY `id_favorit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tb_parfum`
--
ALTER TABLE `tb_parfum`
  MODIFY `id_parfum` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_favorit`
--
ALTER TABLE `tb_favorit`
  ADD CONSTRAINT `tb_favorit_ibfk_1` FOREIGN KEY (`id_parfum`) REFERENCES `tb_parfum` (`id_parfum`) ON DELETE CASCADE;

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `fk_user_transaksi` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
