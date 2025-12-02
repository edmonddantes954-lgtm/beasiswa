-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Des 2025 pada 06.56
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
-- Database: `sistem_pembayaran_ukt`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `beasiswa`
--

CREATE TABLE `beasiswa` (
  `id_beasiswa` int(11) NOT NULL,
  `nama_beasiswa` varchar(100) NOT NULL,
  `sumber_dana` varchar(100) DEFAULT NULL,
  `jenis_potongan` enum('Penuh','Nominal','Persen') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `beasiswa`
--

INSERT INTO `beasiswa` (`id_beasiswa`, `nama_beasiswa`, `sumber_dana`, `jenis_potongan`) VALUES
(1, 'KIP Kuliah', 'Kemendikbud', 'Penuh'),
(2, 'Beasiswa Djarum Plus', 'Djarum Foundation', 'Nominal'),
(3, 'Beasiswa Hafiz', 'Yayasan', 'Penuh');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `prodi` varchar(100) DEFAULT NULL,
  `angkatan` varchar(4) DEFAULT NULL,
  `status_mahasiswa` enum('Aktif','Cuti','Lulus','DO') DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama`, `prodi`, `angkatan`, `status_mahasiswa`) VALUES
('09011282325001', 'Andi Pratama', 'Teknik Informatika', '2023', 'Aktif'),
('09011282325002', 'Budi Santoso', 'Sistem Informasi', '2023', 'Aktif'),
('09011282325003', 'Citra Kirana', 'Teknik Komputer', '2023', 'Aktif'),
('09011282325004', 'Dewi Pertiwi', 'Teknik Informatika', '2022', 'Cuti'),
('09011282325005', 'Eko Patrio', 'Sistem Informasi', '2022', 'Aktif'),
('09011282325006', 'Fajar Ramadhan', 'Teknik Komputer', '2023', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_tagihan` int(11) DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `nomor_referensi_bank` varchar(100) DEFAULT NULL,
  `jumlah_bayar` decimal(12,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_tagihan`, `tanggal_bayar`, `metode_pembayaran`, `nomor_referensi_bank`, `jumlah_bayar`) VALUES
(1, 1, '2024-08-01', 'Transfer BNI', 'BNI12345678', 5000000),
(2, 3, '2024-08-02', 'Transfer Mandiri', 'MDR87654321', 3000000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerima_beasiswa`
--

CREATE TABLE `penerima_beasiswa` (
  `id_penerima` int(11) NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `id_beasiswa` int(11) DEFAULT NULL,
  `id_semester` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penerima_beasiswa`
--

INSERT INTO `penerima_beasiswa` (`id_penerima`, `nim`, `id_beasiswa`, `id_semester`) VALUES
(1, '09011282325002', 1, '20241'),
(2, '09011282325003', 2, '20241'),
(3, '09011282325006', 3, '20241');

-- --------------------------------------------------------

--
-- Struktur dari tabel `semester`
--

CREATE TABLE `semester` (
  `id_semester` varchar(5) NOT NULL,
  `nama_semester` varchar(50) NOT NULL,
  `status_semester` enum('Aktif','Selesai') DEFAULT 'Selesai'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `semester`
--

INSERT INTO `semester` (`id_semester`, `nama_semester`, `status_semester`) VALUES
('20232', 'Genap 2023/2024', 'Selesai'),
('20241', 'Ganjil 2024/2025', 'Aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tagihan`
--

CREATE TABLE `tagihan` (
  `id_tagihan` int(11) NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `id_semester` varchar(5) DEFAULT NULL,
  `id_beasiswa` int(11) DEFAULT NULL,
  `jumlah_tagihan_awal` decimal(12,0) NOT NULL,
  `jumlah_potongan` decimal(12,0) DEFAULT 0,
  `total_yang_dibayar` decimal(12,0) DEFAULT 0,
  `status_tagihan` enum('Belum Lunas','Lunas') DEFAULT 'Belum Lunas',
  `tanggal_jatuh_tempo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tagihan`
--

INSERT INTO `tagihan` (`id_tagihan`, `nim`, `id_semester`, `id_beasiswa`, `jumlah_tagihan_awal`, `jumlah_potongan`, `total_yang_dibayar`, `status_tagihan`, `tanggal_jatuh_tempo`) VALUES
(1, '09011282325001', '20241', NULL, 5000000, 0, 5000000, 'Lunas', '2024-08-20'),
(2, '09011282325002', '20241', 1, 5000000, 5000000, 0, 'Lunas', '2024-08-20'),
(3, '09011282325003', '20241', 2, 5000000, 2000000, 3000000, 'Lunas', '2024-08-20'),
(4, '09011282325004', '20241', NULL, 500000, 0, 0, 'Belum Lunas', '2024-08-20'),
(5, '09011282325005', '20241', NULL, 5000000, 0, 0, 'Belum Lunas', '2024-08-20'),
(6, '09011282325006', '20241', 3, 5000000, 5000000, 0, 'Lunas', '2024-08-20');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `beasiswa`
--
ALTER TABLE `beasiswa`
  ADD PRIMARY KEY (`id_beasiswa`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_tagihan` (`id_tagihan`);

--
-- Indeks untuk tabel `penerima_beasiswa`
--
ALTER TABLE `penerima_beasiswa`
  ADD PRIMARY KEY (`id_penerima`),
  ADD KEY `nim` (`nim`),
  ADD KEY `id_beasiswa` (`id_beasiswa`),
  ADD KEY `id_semester` (`id_semester`);

--
-- Indeks untuk tabel `semester`
--
ALTER TABLE `semester`
  ADD PRIMARY KEY (`id_semester`);

--
-- Indeks untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD KEY `nim` (`nim`),
  ADD KEY `id_semester` (`id_semester`),
  ADD KEY `id_beasiswa` (`id_beasiswa`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `beasiswa`
--
ALTER TABLE `beasiswa`
  MODIFY `id_beasiswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `penerima_beasiswa`
--
ALTER TABLE `penerima_beasiswa`
  MODIFY `id_penerima` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id_tagihan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`);

--
-- Ketidakleluasaan untuk tabel `penerima_beasiswa`
--
ALTER TABLE `penerima_beasiswa`
  ADD CONSTRAINT `penerima_beasiswa_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`),
  ADD CONSTRAINT `penerima_beasiswa_ibfk_2` FOREIGN KEY (`id_beasiswa`) REFERENCES `beasiswa` (`id_beasiswa`),
  ADD CONSTRAINT `penerima_beasiswa_ibfk_3` FOREIGN KEY (`id_semester`) REFERENCES `semester` (`id_semester`);

--
-- Ketidakleluasaan untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`),
  ADD CONSTRAINT `tagihan_ibfk_2` FOREIGN KEY (`id_semester`) REFERENCES `semester` (`id_semester`),
  ADD CONSTRAINT `tagihan_ibfk_3` FOREIGN KEY (`id_beasiswa`) REFERENCES `beasiswa` (`id_beasiswa`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
