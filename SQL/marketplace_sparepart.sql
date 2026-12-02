-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Des 2026 pada 16.37
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `marketplace_sparepart`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `remember_tokens`
--

CREATE TABLE `remember_tokens` (
  `selector` char(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `id_user` int(11) NOT NULL,
  `validator_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sparepart`
--

CREATE TABLE `sparepart` (
  `id_sparepart` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_sparepart` varchar(150) NOT NULL,
  `kategori` enum('Motor','Mobil','Lainnya') NOT NULL,
  `kondisi` enum('Baru','Bekas') NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Tersedia',
  `gambar_url` varchar(500) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sparepart`
--

INSERT INTO `sparepart` (`id_sparepart`, `id_user`, `nama_sparepart`, `kategori`, `kondisi`, `harga`, `deskripsi`, `status`, `gambar_url`, `created_at`) VALUES
(1, 1, 'Kampas Rem Depan Motor Matic', 'Motor', 'Baru', 45000, 'Kampas rem cakram depan, cocok untuk Vario/Beat/Scoopy.', 'Tersedia', 'uploads/sparepart/fca05cea5ba95639ecd33ff56bd787d7.jpg', '2026-11-23 21:34:08'),
(2, 1, 'Busi Iridium Mobil', 'Mobil', 'Baru', 120000, 'Busi iridium tahan lama, 1 set isi 4.', 'Tersedia', 'uploads/sparepart/e4f3c16a6c99ea019c9685a1e2823167.jpg', '2026-11-23 21:34:08'),
(3, 1, 'Velg VND KZR Ring 17 hitam', 'Motor', 'Bekas', 1500000, 'Velg VND KZR Ring 17, Bekas Like NEW', 'Tersedia', 'uploads/sparepart/8eae52fad88c9d1adf8b4ad6de8ed88e.jpg', '2026-11-23 21:34:08'),
(4, 1, 'Aki Kering 12V 5A', 'Lainnya', 'Baru', 350000, 'Aki kering maintenance free, bisa untuk motor besar & genset kecil.', 'Terjual', 'uploads/sparepart/89caa869cf6d7d43c778a6c2918adf50.jpg', '2026-11-23 21:34:08'),
(5, 2, 'shock belakang uk 32', 'Motor', 'Bekas', 1400000, 'shock gp ride it\r\nmodel RDC \r\nuk 32', 'Tersedia', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDJ-YvMuPoASf72l8roY60A6D6AfnMIdk4tTT_pAdnzA&s=10', '2026-11-23 21:56:50'),
(6, 3, 'ban aspira premio sportivo', 'Motor', 'Baru', 400000, 'aspira premio sportivo\r\nring 14\r\nuk 90/80', 'Tersedia', 'uploads/sparepart/cf30246ab404f02bd765004df4627ff5.jpg', '2026-11-23 22:20:17'),
(7, 1, 'Kampas Rem Belakang Honda Beat', 'Motor', 'Baru', 38000, 'Kampas rem belakang untuk penggunaan harian, siap pasang.', 'Tersedia', 'uploads/sparepart/a5a2ce1108b1711fe19fce37c1fef51b.jpg', '2026-12-01 22:27:30'),
(8, 1, 'Filter Udara Yamaha NMAX', 'Motor', 'Baru', 65000, 'Filter udara pengganti dengan aliran udara optimal.', 'Tersedia', 'uploads/sparepart/a3c40c35451452b616f51f40dae238bf.jpg', '2026-12-01 22:27:30'),
(9, 1, 'Set Rantai dan Gear Supra X', 'Motor', 'Baru', 185000, 'Paket rantai dan gear depan-belakang, material kuat.', 'Tersedia', 'uploads/sparepart/231726bf758b032bb55900dc795a1dce.jpg', '2026-12-01 22:27:30'),
(10, 1, 'Shockbreaker Belakang Vario', 'Motor', 'Bekas', 240000, 'shockbreaker, fungsi normal dan tidak bocor.', 'Tersedia', 'uploads/sparepart/b0c12fe550d1cf7bbdd673f743d26bc8.jpg', '2026-12-01 22:27:30'),
(11, 1, 'Spion Lipat Universal Motor', 'Motor', 'Baru', 55000, 'Sepasang spion model lipat dengan ulir universal.', 'Tersedia', 'uploads/sparepart/80f6ec70b07630ed78dc632c83b936d7.jpg', '2026-12-01 22:27:30'),
(12, 1, 'Lampu LUXIMOS LED Depan Motor H6', 'Motor', 'Baru', 89000, 'Lampu LED terang dengan konsumsi daya rendah.', 'Tersedia', 'uploads/sparepart/17bd42e95a6360d8992cd507164bf385.jpg', '2026-12-01 22:27:30'),
(13, 1, 'Ban Pirelli Diablo Tubeless 80/90-14', 'Motor', 'Baru', 275000, 'Ban tubeless baru untuk motor matic ring 14.', 'Tersedia', 'uploads/sparepart/7a2385701c8a43320a5b2723840bc26a.jpg', '2026-12-01 22:27:30'),
(14, 1, 'Handle Rem CNC Universal', 'Motor', 'Baru', 72000, 'Set tuas rem aluminium CNC, nyaman digenggam.', 'Tersedia', 'uploads/sparepart/1d84e9ac48a32cd8093252adb36bd02c.jpg', '2026-12-01 22:27:30'),
(15, 1, 'Radiator Vario LED OLD', 'Motor', 'Bekas', 320000, 'Radiator bekas pakai, sirip utuh dan tidak bocor.', 'Tersedia', 'uploads/sparepart/f42061b047f81c0cbe5610129e52a186.jpg', '2026-12-01 22:27:30'),
(16, 1, 'Filter Oli Motor Matic', 'Motor', 'Baru', 28000, 'Filter oli pengganti untuk servis rutin.', 'Tersedia', 'uploads/sparepart/0025eb542f2e4e6c4e8f8ce31dc51c17.jpg', '2026-12-01 22:27:30'),
(17, 1, 'Kampas Kopling Suzuki Satria', 'Motor', 'Baru', 98000, 'Satu set kampas kopling dengan daya cengkeram baik.', 'Tersedia', 'uploads/sparepart/1d6d64f0e7fbaafba4a83919d71c734f.jpg', '2026-12-01 22:27:30'),
(18, 1, 'CDI Racing Motor Bebek', 'Motor', 'Bekas', 175000, 'CDI racing kondisi normal, cocok untuk motor bebek.', 'Tersedia', 'uploads/sparepart/5e5885a1a800f3d0d31b457edd60710b.jpg', '2026-12-01 22:27:30'),
(19, 1, 'Throttle Body Vario 125', 'Motor', 'Bekas', 390000, 'Throttle body copotan, sudah dibersihkan dan siap digunakan.', 'Tersedia', 'uploads/sparepart/19e58debd229e248e76a98d346cb7d5e.jpg', '2026-12-01 22:27:30'),
(20, 1, 'Jok Motor beat karbu Anti Slip', 'Motor', 'Baru', 155000, 'Jok pengganti dengan bahan anti slip dan jahitan rapi.', 'Tersedia', 'uploads/sparepart/4d0e10e396cad204e6403254b0406a2f.jpg', '2026-12-01 22:27:30'),
(21, 1, 'Windshield Touring Motor', 'Motor', 'Baru', 210000, 'Windshield bening untuk kenyamanan berkendara jarak jauh.', 'Tersedia', 'uploads/sparepart/aeb244c72c592c7c5f5d8c11bf8df3ce.jpg', '2026-12-01 22:27:30'),
(22, 1, 'Knalpot CB, GL, MP, Tiger model supra FI', 'Motor', 'Bekas', 425000, 'Knalpot harian suara halus, kondisi terawat.', 'Tersedia', 'uploads/sparepart/1c31e7d50fee7fa2a6d93763e92acf76.jpg', '2026-12-01 22:27:30'),
(23, 1, 'Bootstep Belakang Motor megapro', 'Motor', 'Baru', 46000, 'Bootstep MP, chrome, material kokoh.', 'Tersedia', 'uploads/sparepart/a5e14e014917e8c60ea47c76e61029cf.jpg', '2026-12-01 22:27:30'),
(24, 1, 'Speedometer Digital ninja ss', 'Motor', 'Baru', 400000, 'Panel meter digital ninja ss dengan indikator kecepatan dan bahan bakar.', 'Tersedia', 'uploads/sparepart/d8325581d0733b322908e5bbe86118ae.jpg', '2026-12-01 22:27:30'),
(25, 1, 'Bearing Roda Motor 6202', 'Motor', 'Baru', 32000, 'Bearing roda presisi untuk putaran halus dan stabil.', 'Tersedia', 'uploads/sparepart/d53a8a5f3d031e90739db4bfa1c5273d.jpg', '2026-12-01 22:27:30'),
(26, 1, 'Aki Motor 5Ah Maintenance Free', 'Motor', 'Baru', 215000, 'Aki kering 5Ah, praktis tanpa perawatan rutin.', 'Tersedia', 'uploads/sparepart/737805e49714732a5ac509689fe7943a.jpg', '2026-12-01 22:27:30'),
(27, 1, 'Kampas Rem Mobil Avanza', 'Mobil', 'Baru', 185000, 'Kampas rem depan untuk pengereman nyaman dan minim debu.', 'Tersedia', 'uploads/sparepart/d0bcee5304d9f86b84eb76bc1cdda6d1.jpg', '2026-12-01 22:27:30'),
(28, 1, 'Filter Udara Toyota Innova', 'Mobil', 'Baru', 95000, 'Filter udara mesin untuk menjaga performa dan efisiensi.', 'Tersedia', 'uploads/sparepart/bee0f95ed1934fa6657d817fb23225f3.jpg', '2026-12-01 22:27:30'),
(29, 1, 'Wiper Mobil 16 dan 24 Inch', 'Mobil', 'Baru', 78000, 'Sepasang wiper universal dengan sapuan bersih.', 'Tersedia', 'uploads/sparepart/1c12d324b8f9d34c703569c5559c6327.jpg', '2026-12-01 22:27:30'),
(30, 1, 'Lampu LED H4 Mobil', 'Mobil', 'Baru', 195000, 'Sepasang lampu LED H4 dengan pemasangan plug and play.', 'Tersedia', 'uploads/sparepart/19e9530bffcaece23c2620d22257c5e9.jpg', '2026-12-01 22:27:30'),
(31, 1, 'Filter Oli Honda Jazz', 'Mobil', 'Baru', 42000, 'Filter oli baru untuk perawatan mesin berkala.', 'Tersedia', 'uploads/sparepart/39e9ba8f6a4f4fcdd0ca89e06f0a06bd.jpg', '2026-12-01 22:27:30'),
(32, 1, 'Shockbreaker Depan Mobilio', 'Mobil', 'Bekas', 680000, 'Sepasang shockbreaker copotan kondisi baik dan tidak bocor.', 'Tersedia', 'uploads/sparepart/c50c0c029076e2fef3a1cca14775abd1.jpg', '2026-12-01 22:27:30'),
(33, 1, 'Karet Karpet Mobil Universal', 'Mobil', 'Baru', 145000, 'Set karpet dasar mudah dibersihkan untuk berbagai tipe mobil.', 'Tersedia', 'uploads/sparepart/eead10fead0c7a065fcb3093646667b9.jpg', '2026-12-01 22:27:30'),
(34, 1, 'Cover Jok Mobil 5 Seater', 'Mobil', 'Baru', 385000, 'Sarung jok lima penumpang, bahan kuat dan mudah dipasang.', 'Tersedia', 'uploads/sparepart/02417542d53b5c13571d28f79d46605d.webp', '2026-12-01 22:27:30'),
(35, 1, 'Klakson Keong 12V', 'Mobil', 'Baru', 115000, 'Sepasang klakson keong dengan suara lantang.', 'Tersedia', 'uploads/sparepart/c70063c4aa27fc29301464f1a2c0d9ad.jpg', '2026-12-01 22:27:30'),
(36, 1, 'Kamera Parkir Mundur', 'Mobil', 'Baru', 175000, 'Kamera parkir tahan air dengan tampilan sudut lebar.', 'Tersedia', 'uploads/sparepart/090d26ac522f992d3e3c2fda9ae5c949.webp', '2026-12-01 22:27:30'),
(37, 1, 'Aki Mobil 45Ah', 'Mobil', 'Baru', 920000, 'Aki mobil 45Ah dengan garansi toko tiga bulan.', 'Tersedia', 'uploads/sparepart/d7ca0762ad867716ce603d4ba31d2fcc.jpg', '2026-12-01 22:27:30'),
(38, 1, 'Belt Alternator Mobil', 'Mobil', 'Baru', 135000, 'Belt alternator baru, lentur dan tahan panas.', 'Tersedia', 'uploads/sparepart/a41d2e06df64851f3ca7042f7314f50c.jpg', '2026-12-01 22:27:30'),
(39, 1, 'Busi Mobil Platinum 4 Buah', 'Mobil', 'Baru', 245000, 'Paket empat busi platinum untuk pembakaran optimal.', 'Tersedia', 'uploads/sparepart/702b4e57cd94aaae59fc51cd99edf51d.jpg', '2026-12-01 22:27:30'),
(40, 1, 'Karet Wiper Belakang', 'Mobil', 'Baru', 35000, 'Karet wiper belakang pengganti, pemasangan mudah.', 'Tersedia', 'uploads/sparepart/e62e61866829607945fe07f1e3077832.jpg', '2026-12-01 22:27:30'),
(41, 1, 'Sensor Oksigen Mobil', 'Mobil', 'Bekas', 285000, 'Sensor oksigen copotan, sudah diuji dan berfungsi normal.', 'Tersedia', 'uploads/sparepart/29cf5788851d40557fef97b522e7d577.jpg', '2026-12-01 22:27:30'),
(42, 1, 'Spion Elektrik HRV Kanan', 'Mobil', 'Bekas', 475000, 'Spion elektrik HRV kanan kondisi baik, warna hitam.', 'Tersedia', 'uploads/sparepart/503291f181de4b80e6c9518efa3f5c8b.jpg', '2026-12-01 22:27:30'),
(43, 1, 'Radiator Coolant 1 Liter', 'Mobil', 'Baru', 48000, 'Cairan pendingin radiator siap pakai untuk mobil.', 'Tersedia', 'uploads/sparepart/bc87a809604b0c9443984889ac32c73d.jpg', '2026-12-01 22:27:30'),
(44, 1, 'Kampas Kopling Mobil Carry', 'Mobil', 'Baru', 325000, 'Set kampas kopling mobil untuk penggantian berkala.', 'Tersedia', 'uploads/sparepart/ba214a144b94b45c1946ecf83d40364b.jpg', '2026-12-01 22:27:30'),
(45, 1, 'Bohlam Sein Mobil T20', 'Mobil', 'Baru', 25000, 'Bohlam sein pengganti dengan cahaya terang.', 'Tersedia', 'uploads/sparepart/79f40da6c6d4cfdf83d7009ab49a8725.jpg', '2026-12-01 22:27:30'),
(46, 1, 'Kunci Roda Palang 4', 'Lainnya', 'Baru', 85000, 'Kunci roda baja kuat untuk kebutuhan darurat di jalan.', 'Tersedia', 'uploads/sparepart/7dd1d947c9164046330d752ccb6c6e64.jpg', '2026-12-01 22:27:30'),
(47, 1, 'Pompa Angin Elektrik Portable', 'Lainnya', 'Baru', 235000, 'Pompa ban elektrik ringkas dengan pengukur tekanan digital.', 'Tersedia', 'uploads/sparepart/25e12af021af9085e553fe3262b4d36d.jpg', '2026-12-01 22:27:30'),
(48, 1, 'Toolkit Mekanik 46 pcs', 'Lainnya', 'Baru', 295000, 'Set perkakas lengkap untuk perawatan kendaraan rumahan.', 'Tersedia', 'uploads/sparepart/37b4f670781567317378efe13812f5bd.jpg', '2026-12-01 22:27:30'),
(49, 1, 'Dashcam Full HD', 'Lainnya', 'Baru', 475000, 'Dashcam Full HD dengan layar dan perekaman loop.', 'Tersedia', 'uploads/sparepart/d987da8369a25075fd1e893dde804bf6.jpg', '2026-12-01 22:27:30'),
(50, 1, 'Helm Half Face Retro', 'Lainnya', 'Baru', 285000, 'Helm half face bergaya retro dengan kaca bening.', 'Tersedia', 'uploads/sparepart/801847aa57c6a429b6ea8215ebdcc65a.jpg', '2026-12-01 22:27:30'),
(51, 1, 'Cover Mobil Outdoor', 'Lainnya', 'Baru', 310000, 'Cover pelindung kendaraan dari debu dan cuaca untuk pemakaian luar ruang.', 'Tersedia', 'uploads/sparepart/4bb3049cc8ffbce974a18c0ac486c036.jpg', '2026-12-01 22:27:30'),
(52, 1, 'Car Audio Bluetooth 1 DIN', 'Lainnya', 'Bekas', 320000, 'Head unit Bluetooth bekas pakai, semua fungsi normal.', 'Tersedia', 'uploads/sparepart/65af2fc126eaf06fbe5863261903f9c8.jpg', '2026-12-01 22:27:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `alamat` varchar(255) NOT NULL DEFAULT '',
  `foto_profil` varchar(500) NOT NULL DEFAULT '',
  `foto_sampul` varchar(500) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `no_wa`, `alamat`, `foto_profil`, `foto_sampul`, `password`, `created_at`) VALUES
(1, 'budi', '081234360108', 'Maguwo, sleman, Yogyakarta', 'uploads/profile/64c255af6bda5d7c9ef7216ee17aaa9d.jpg', 'uploads/profile/631a721c8449c6b726be693e4cb597fc.jpg', '$2y$12$t9dvKnFHKiblyD5ALOQ0cO2zTua93cdfCkWKt/iX0F5f/HJPyWUG6', '2026-11-23 21:34:08'),
(2, 'pelita', '087779051017', 'Semarang', 'uploads/profile/c60412304788b243f4ec2319927495b1.jpg', 'uploads/profile/0945cc4ff4b46adc37d76d1b32336814.jpg', '$2y$12$7svwmWRMSzC2.8doWpeQO.Fm.del/nqY1q6cMoXgK/UFqfX.aE0Ty', '2026-11-23 21:38:12'),
(3, 'pais', '081373723690', 'Batam', '', '', '$2y$12$zfaUyFxtfi8HlcTdGt21nuGI1bA/GnV5s6A0YSsvcB21.87fMASZ2', '2026-11-23 22:11:52');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD PRIMARY KEY (`selector`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `expires_at` (`expires_at`);

--
-- Indeks untuk tabel `sparepart`
--
ALTER TABLE `sparepart`
  ADD PRIMARY KEY (`id_sparepart`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `sparepart`
--
ALTER TABLE `sparepart`
  MODIFY `id_sparepart` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD CONSTRAINT `fk_remember_tokens_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sparepart`
--
ALTER TABLE `sparepart`
  ADD CONSTRAINT `fk_sparepart_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
