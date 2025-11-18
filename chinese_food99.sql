-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Nov 2025 pada 08.19
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chinese_food99`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `nama`, `kategori`, `deskripsi`, `harga`, `gambar`) VALUES
(1, 'Cumi Saus Tomat', 'cumi', 'Cumi yang diolah dengan memberi saus tomat diatasnya', 20000, '608a7ed4d788f.jpg'),
(2, 'Cumi Lada Hitam', 'cumi', 'Cumi yang diolah dengan memberi saus lada hitam diatasnya', 19000, 'cumi_lada_hitam.jpg'),
(3, 'Cumi Asam Manis', 'cumi', 'Cumi yang diolah jadi asam manis membuat manis ketika mengunyahnya', 20000, 'cumi_asam_manis.jpeg'),
(4, 'Cumi Goreng Tepung', 'cumi', 'Cumi yang diolah dengan diselimuti tepung sehingga menjadi crispy', 18000, 'cumi_goreng_tepung.jpg'),
(5, 'Tumis Kangkung', 'kangkung', 'Tumis kangkung khas chinese_food99 yang menggoda selera', 15000, 'tumis kangkung.jpg'),
(6, 'Kangkung Tauco Tiram', 'kangkung', 'Kangkung tauco yang dihadirkan dengan lezat dan tidak membuat bosan', 16000, 'tauco.jpg'),
(7, 'Hot Plate Ayam', 'hotplate', 'Ayam yang disajikan diatas hot plate panas membuatnya panas selalu', 25000, 'ayam.jpg'),
(8, 'Hot Plate Sapi ada Hitam', 'hotplate', 'Bahan yang dipilih dari sapi kualitas tinggi sehingga tidak akan mengecewakan selera makan', 26000, 'sapi.jpg'),
(9, 'Es Jeruk', 'minuman', 'Minuman Menyegarkan ', 3000, 'es jeruk.jpg'),
(10, 'Es Teh', 'minuman', 'Minuman Menyegarkan', 3000, 'es teh.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `isi_pesanan` text NOT NULL,
  `metode` varchar(50) NOT NULL,
  `pilihan` varchar(50) NOT NULL,
  `catatan` text DEFAULT NULL,
  `status_notifikasi` varchar(50) DEFAULT 'baru',
  `status_pesanan` varchar(50) DEFAULT 'Menunggu Konfirmasi',
  `tanggal` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `username`, `isi_pesanan`, `metode`, `pilihan`, `catatan`, `status_notifikasi`, `status_pesanan`, `tanggal`) VALUES
(1, 'royco', '{\"Cumi Asam Manis\":{\"nama\":\"Cumi Asam Manis\",\"harga\":35000,\"jumlah\":1,\"gambar\":\"..\\/img\\/cumi_asam_manis.jpeg\"},\"Cumi Goreng Tepung\":{\"nama\":\"Cumi Goreng Tepung\",\"harga\":32000,\"jumlah\":1,\"gambar\":\"..\\/img\\/cumi_goreng_tepung.jpg\"}}', 'CASH', 'Makan di Tempat', '', 'baru', 'Selesai', '2025-06-22 18:17:19'),
(2, 'testinguser', '{\"Cumi Saus Tomat\":{\"nama\":\"Cumi Saus Tomat\",\"harga\":20000,\"jumlah\":2,\"gambar\":\"..\\/uploads\\/608a7ed4d788f.jpg\"}}', 'CASH', 'Makan di Tempat', 'cepet matang', 'baru', 'Selesai', '2025-06-24 07:39:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promo`
--

CREATE TABLE `promo` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_akhir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `promo`
--

INSERT INTO `promo` (`id`, `judul`, `deskripsi`, `gambar`, `tanggal_mulai`, `tanggal_akhir`) VALUES
(1, 'Promo Imlek 20%', 'Dapatkan promo 20% dalam merayakan imlek ', 'promo.jpg', '2025-06-24', '2025-06-30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(10, 'admin', '$2y$10$Q/u9TghIlYiINl9SpTv9qOqJZJpbiIk3vXnMhOMwo0SJO6KY1MGeW', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `promo`
--
ALTER TABLE `promo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
