-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 17 Des 2026 pada 12.19
-- Versi server: 8.0.30
-- Versi PHP: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `rams`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id_pengajuan` int NOT NULL,
  `id_pengguna` int NOT NULL,
  `kategori` enum('akademik','nonakademik') COLLATE utf8mb4_unicode_ci NOT NULL,
  `subkategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penyelenggara` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kegiatan` date NOT NULL,
  `lokasi` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tingkat_kegiatan` enum('institusi','kabupaten_kota','provinsi','nasional','internasional') COLLATE utf8mb4_unicode_ci NOT NULL,
  `capaian` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tautan_bukti` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tautan_foto_mahasiswa` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nama_dospem` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip_dospem` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tautan_foto_dospem` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('terkirim','tolak','terbit') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terkirim',
  `dibuat_pada` datetime DEFAULT CURRENT_TIMESTAMP,
  `diubah_pada` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int NOT NULL,
  `nama_lengkap` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_identitas` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `surel` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kata_sandi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peran` enum('mahasiswa','media') COLLATE utf8mb4_unicode_ci NOT NULL,
  `dibuat_pada` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama_lengkap`, `nomor_identitas`, `surel`, `kata_sandi`, `peran`, `dibuat_pada`) VALUES
(1, 'Tim Media', NULL, 'tim.media@undiksha.ac.id', '$2y$10$7s9MzQKNG7dXgh/Ds/stB.DdLBb31Mi6synwDO2fhr8zfyvKCHpl2', 'media', '2026-12-17 19:59:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `publikasi`
--

CREATE TABLE `publikasi` (
  `id_publikasi` int NOT NULL,
  `id_pengajuan` int NOT NULL,
  `id_penerbit` int NOT NULL,
  `media_publikasi` enum('instagram','situs_web','facebook','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tautan_publikasi` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diterbitkan_pada` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_verifikasi`
--

CREATE TABLE `riwayat_verifikasi` (
  `id_verifikasi` int NOT NULL,
  `id_pengajuan` int NOT NULL,
  `id_pemeriksa` int NOT NULL,
  `keputusan` enum('tolak','terbit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `diperiksa_pada` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id_pengajuan`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `surel` (`surel`),
  ADD UNIQUE KEY `nomor_identitas` (`nomor_identitas`);

--
-- Indeks untuk tabel `publikasi`
--
ALTER TABLE `publikasi`
  ADD PRIMARY KEY (`id_publikasi`),
  ADD KEY `id_pengajuan` (`id_pengajuan`),
  ADD KEY `id_penerbit` (`id_penerbit`);

--
-- Indeks untuk tabel `riwayat_verifikasi`
--
ALTER TABLE `riwayat_verifikasi`
  ADD PRIMARY KEY (`id_verifikasi`),
  ADD KEY `id_pengajuan` (`id_pengajuan`),
  ADD KEY `id_pemeriksa` (`id_pemeriksa`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id_pengajuan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `publikasi`
--
ALTER TABLE `publikasi`
  MODIFY `id_publikasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `riwayat_verifikasi`
--
ALTER TABLE `riwayat_verifikasi`
  MODIFY `id_verifikasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD CONSTRAINT `pengajuan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);

--
-- Ketidakleluasaan untuk tabel `publikasi`
--
ALTER TABLE `publikasi`
  ADD CONSTRAINT `publikasi_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`),
  ADD CONSTRAINT `publikasi_ibfk_2` FOREIGN KEY (`id_penerbit`) REFERENCES `pengguna` (`id_pengguna`);

--
-- Ketidakleluasaan untuk tabel `riwayat_verifikasi`
--
ALTER TABLE `riwayat_verifikasi`
  ADD CONSTRAINT `riwayat_verifikasi_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`),
  ADD CONSTRAINT `riwayat_verifikasi_ibfk_2` FOREIGN KEY (`id_pemeriksa`) REFERENCES `pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
