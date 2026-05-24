-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 11 Des 2025 pada 06.32
-- Versi server: 8.0.30
-- Versi PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_absensimagang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_absensi`
--

CREATE TABLE `tbl_absensi` (
  `id_absensi` int NOT NULL,
  `id_mahasiswa` int DEFAULT NULL,
  `status` int DEFAULT NULL,
  `waktu` time DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_absensi`
--

INSERT INTO `tbl_absensi` (`id_absensi`, `id_mahasiswa`, `status`, `waktu`, `tanggal`) VALUES
(82, 5, 2, '00:54:20', '2025-11-20'),
(83, 6, 2, '01:00:11', '2025-11-20'),
(84, 7, 1, '10:09:34', '2025-11-20'),
(85, 8, 1, '10:40:00', '2025-11-29'),
(86, 8, 1, '12:42:00', '2025-11-30'),
(87, 5, 1, '01:05:22', '2025-11-30'),
(88, 5, 1, '08:18:00', '2025-12-01'),
(89, 6, 2, '01:56:00', '2025-12-01'),
(90, 8, 1, '09:55:00', '2025-12-02'),
(91, 5, 2, '11:17:00', '2025-12-05'),
(92, 6, 2, '11:29:00', '2025-12-06'),
(93, 6, 1, '11:19:00', '2025-12-13'),
(94, 9, 1, '10:36:00', '2025-12-01'),
(95, 8, 2, '11:33:00', '2025-12-01'),
(96, 9, 1, '13:33:00', '2025-12-06'),
(97, 9, 1, '11:52:00', '2025-12-16'),
(98, 8, 1, '10:37:09', '2025-12-11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id_admin` int NOT NULL,
  `kode_admin` varchar(4) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `nip` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_admin`
--

INSERT INTO `tbl_admin` (`id_admin`, `kode_admin`, `nama`, `nip`, `email`) VALUES
(1, 'A001', 'Muhammad Pradana', '2022122501', 'mhdpradana12@gmail.com'),
(3, 'A003', 'Mas Farhan', '1223456788', 'masfarhan@gmail.com'),
(4, 'A004', 'mas candra', '11111111111111', 'mascandra@gmail.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_alasan`
--

CREATE TABLE `tbl_alasan` (
  `id_alasan` int NOT NULL,
  `id_mahasiswa` int DEFAULT NULL,
  `alasan` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_alasan`
--

INSERT INTO `tbl_alasan` (`id_alasan`, `id_mahasiswa`, `alasan`, `tanggal`) VALUES
(6, 5, 'nikahan', '2025-11-20'),
(7, 6, 'sakit', '2025-11-20'),
(8, 7, '', '2025-11-20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kegiatan`
--

CREATE TABLE `tbl_kegiatan` (
  `id_kegiatan` int NOT NULL,
  `id_mahasiswa` int DEFAULT NULL,
  `kegiatan` varchar(255) DEFAULT NULL,
  `waktu_awal` time DEFAULT NULL,
  `waktu_akhir` time DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_kegiatan`
--

INSERT INTO `tbl_kegiatan` (`id_kegiatan`, `id_mahasiswa`, `kegiatan`, `waktu_awal`, `waktu_akhir`, `tanggal`) VALUES
(158, 5, 'ngodoong', '09:18:00', '12:20:00', '2025-11-20'),
(160, 6, 'nulis arsip', '13:41:00', '14:41:00', '2025-11-20'),
(161, 5, 'nulis arsip', '03:59:00', '23:02:00', '2025-11-29'),
(162, 5, 'musikan555555555555555', '00:57:00', '00:00:00', '2025-11-30'),
(163, 8, 'ngopi', '14:05:00', '15:06:00', '2025-11-30'),
(164, 5, 'ppppppp', '11:49:00', '11:49:00', '2025-12-01'),
(165, 5, 'mmmm', '12:10:00', '12:11:00', '2025-12-05'),
(166, 9, 'makan', '12:07:00', '12:09:00', '2025-12-01'),
(167, 9, 'masukkkkkk', '11:13:00', '13:14:00', '2025-12-01'),
(168, 9, 'fix eror', '14:19:00', '11:23:00', '2025-12-01'),
(169, 5, 'xxxx', '12:35:00', '12:37:00', '2025-12-01'),
(170, 5, 'makanaannnnnn', '12:39:00', '12:43:00', '2025-12-01'),
(171, 8, 'makan', '21:52:00', '21:56:00', '2025-12-05'),
(172, 8, 'nulis skripsi', '11:56:00', '13:56:00', '2025-12-11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_mahasiswa`
--

CREATE TABLE `tbl_mahasiswa` (
  `id_mahasiswa` int NOT NULL,
  `kode_mahasiswa` varchar(4) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `universitas` varchar(255) DEFAULT NULL,
  `jurusan` varchar(255) DEFAULT NULL,
  `nim` varchar(255) DEFAULT NULL,
  `mulai_magang` date DEFAULT NULL,
  `akhir_magang` date DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `no_telp` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_mahasiswa`
--

INSERT INTO `tbl_mahasiswa` (`id_mahasiswa`, `kode_mahasiswa`, `nama`, `universitas`, `jurusan`, `nim`, `mulai_magang`, `akhir_magang`, `alamat`, `no_telp`, `foto`) VALUES
(5, 'M005', 'rere', 'Universitas Islam Lamongan', 'hdhdhdh', '888888888', '2025-11-08', '2025-12-31', 'mabng', '00000000000', 'wallhaven-eo6vz8.jpg'),
(6, 'M006', 'wildan', 'Universitas Islam Lamongan', 'sipil', '1234555555', '2025-11-01', '2025-11-30', 'lamongan', '1234566677', 'dreamina-2025-11-05-4686-Desain poster digital vertikal (rasio 9_....png'),
(7, 'M007', 'ilham', 'itb', 'informatika', '909090909', '2025-11-01', '2025-11-29', 'mantup', '1234566677', '1e4b6fd6468d856f707d50d1b9085fa9.jpg'),
(8, 'M008', 'Muhammad Ma&#039;ruf Almujaahid', 'itb', 'informatika', '11111111111', '2025-11-01', '2025-12-30', 'modo,lamongan', '1234566677', '78df0c00bc8a365b0669e71ee09435d4.jpg'),
(9, 'M009', 'syamsal', 'unisla', 'ti', '00909099', '2025-12-01', '2025-12-31', 'waruk', '09875333333', 'logo unisla.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_setting_absensi`
--

CREATE TABLE `tbl_setting_absensi` (
  `id_waktu` int DEFAULT NULL,
  `mulai_absen` time DEFAULT NULL,
  `akhir_absen` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_setting_absensi`
--

INSERT INTO `tbl_setting_absensi` (`id_waktu`, `mulai_absen`, `akhir_absen`) VALUES
(1, '08:00:00', '15:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_site`
--

CREATE TABLE `tbl_site` (
  `id_site` int DEFAULT NULL,
  `nama_instansi` varchar(255) DEFAULT NULL,
  `pimpinan` varchar(255) DEFAULT NULL,
  `pembimbing` varchar(255) DEFAULT NULL,
  `no_telp` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_site`
--

INSERT INTO `tbl_site` (`id_site`, `nama_instansi`, `pimpinan`, `pembimbing`, `no_telp`, `alamat`, `website`, `logo`) VALUES
(1, 'Sapacode ID', 'Mas Farhan', 'Mas Candra', '082244617502', 'RT.003/RW.004 Ds.Parengan, Kec.Maduran, Kab.Lamongan', 'Sapacode.go.id', 'Gambar WhatsApp 2025-10-31 pukul 10.43.02_36c83f96.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int NOT NULL,
  `kode_pengguna` varchar(4) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `level` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `kode_pengguna`, `username`, `password`, `level`) VALUES
(1, 'A001', 'pradana', 'e10adc3949ba59abbe56e057f20f883e', 'Admin'),
(3, 'M001', '062030701635', 'e10adc3949ba59abbe56e057f20f883e', 'Mahasiswa'),
(4, 'M002', '062030701636', 'e10adc3949ba59abbe56e057f20f883e', 'Mahasiswa'),
(5, 'M003', '062030701634', 'e10adc3949ba59abbe56e057f20f883e', 'Mahasiswa'),
(6, 'M004', 'bagas', 'e10adc3949ba59abbe56e057f20f883e', 'Mahasiswa'),
(7, 'M005', 'rere', 'c33367701511b4f6020ec61ded352059', 'Mahasiswa'),
(8, 'A003', 'masfarhan', 'e10adc3949ba59abbe56e057f20f883e', 'Admin'),
(9, 'M006', 'wildan', 'e10adc3949ba59abbe56e057f20f883e', 'Mahasiswa'),
(10, 'A004', 'candra', 'e10adc3949ba59abbe56e057f20f883e', 'Admin'),
(11, 'M007', 'ilham', 'e10adc3949ba59abbe56e057f20f883e', 'Mahasiswa'),
(12, 'M008', 'maruf', 'e10adc3949ba59abbe56e057f20f883e', 'Mahasiswa'),
(13, 'M009', 'syamsal', 'e10adc3949ba59abbe56e057f20f883e', 'Mahasiswa');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `tbl_absensi`
--
ALTER TABLE `tbl_absensi`
  ADD PRIMARY KEY (`id_absensi`),
  ADD KEY `tbl_absensi_ibfk1_1` (`id_mahasiswa`);

--
-- Indeks untuk tabel `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD KEY `kode_admin` (`kode_admin`);

--
-- Indeks untuk tabel `tbl_alasan`
--
ALTER TABLE `tbl_alasan`
  ADD PRIMARY KEY (`id_alasan`),
  ADD KEY `tbl_alasan_ibfk1_1` (`id_mahasiswa`);

--
-- Indeks untuk tabel `tbl_kegiatan`
--
ALTER TABLE `tbl_kegiatan`
  ADD PRIMARY KEY (`id_kegiatan`),
  ADD KEY `tbl_kegiatan_ibfk1_1` (`id_mahasiswa`);

--
-- Indeks untuk tabel `tbl_mahasiswa`
--
ALTER TABLE `tbl_mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`),
  ADD KEY `kode_mahasiswa` (`kode_mahasiswa`);

--
-- Indeks untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `kode_pengguna` (`kode_pengguna`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_absensi`
--
ALTER TABLE `tbl_absensi`
  MODIFY `id_absensi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT untuk tabel `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_alasan`
--
ALTER TABLE `tbl_alasan`
  MODIFY `id_alasan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tbl_kegiatan`
--
ALTER TABLE `tbl_kegiatan`
  MODIFY `id_kegiatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT untuk tabel `tbl_mahasiswa`
--
ALTER TABLE `tbl_mahasiswa`
  MODIFY `id_mahasiswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_absensi`
--
ALTER TABLE `tbl_absensi`
  ADD CONSTRAINT `tbl_absensi_ibfk1_1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `tbl_mahasiswa` (`id_mahasiswa`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD CONSTRAINT `tbl_admin_ibfk_1` FOREIGN KEY (`kode_admin`) REFERENCES `tbl_user` (`kode_pengguna`);

--
-- Ketidakleluasaan untuk tabel `tbl_alasan`
--
ALTER TABLE `tbl_alasan`
  ADD CONSTRAINT `tbl_alasan_ibfk1_1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `tbl_mahasiswa` (`id_mahasiswa`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_kegiatan`
--
ALTER TABLE `tbl_kegiatan`
  ADD CONSTRAINT `tbl_kegiatan_ibfk1_1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `tbl_mahasiswa` (`id_mahasiswa`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tbl_mahasiswa`
--
ALTER TABLE `tbl_mahasiswa`
  ADD CONSTRAINT `tbl_mahasiswa_ibfk_1` FOREIGN KEY (`kode_mahasiswa`) REFERENCES `tbl_user` (`kode_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
