-- Database: marketplace_sparepart
CREATE DATABASE IF NOT EXISTS `marketplace_sparepart` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `marketplace_sparepart`;

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `alamat` varchar(255) NOT NULL DEFAULT '',
  `foto_profil` varchar(500) NOT NULL DEFAULT '',
  `foto_sampul` varchar(500) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `remember_tokens` (
  `selector` char(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `id_user` int(11) NOT NULL,
  `validator_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`selector`),
  KEY `id_user` (`id_user`),
  KEY `expires_at` (`expires_at`),
  CONSTRAINT `fk_remember_tokens_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `sparepart` (
  `id_sparepart` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `nama_sparepart` varchar(150) NOT NULL,
  `kategori` enum('Motor','Mobil','Lainnya') NOT NULL,
  `kondisi` enum('Baru','Bekas') NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Tersedia',
  `gambar_url` varchar(500) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_sparepart`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `fk_sparepart_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id_user`, `username`, `no_wa`, `alamat`, `password`) VALUES
(1, 'budi', '081234567890', 'Jakarta', '$2y$10$RVRNpNI/gJcMTxcTgJTgbeM9I9Q5.NPYCGtxY/sw8PqzW8SHHzl76');

INSERT INTO `sparepart` (`id_user`, `nama_sparepart`, `kategori`, `kondisi`, `harga`, `deskripsi`, `status`, `gambar_url`) VALUES
(1, 'Kampas Rem Depan Motor Matic', 'Motor', 'Baru', 45000, 'Kampas rem cakram depan, cocok untuk Vario/Beat/Scoopy.', 'Tersedia', 'https://placehold.co/600x400?text=Kampas+Rem'),
(1, 'Busi Iridium Mobil', 'Mobil', 'Baru', 120000, 'Busi iridium tahan lama, 1 set isi 4.', 'Tersedia', 'https://placehold.co/600x400?text=Busi+Iridium'),
(1, 'Velg Racing Bekas Ring 15', 'Mobil', 'Bekas', 1500000, 'Velg racing 4 buah, kondisi 90%, tanpa bengkok.', 'Tersedia', 'https://placehold.co/600x400?text=Velg+Racing'),
(1, 'Aki Kering 12V', 'Lainnya', 'Baru', 350000, 'Aki kering maintenance free, bisa untuk motor besar & genset kecil.', 'Terjual', 'https://placehold.co/600x400?text=Aki+Kering');

INSERT INTO `sparepart` (`id_user`, `nama_sparepart`, `kategori`, `kondisi`, `harga`, `deskripsi`, `status`, `gambar_url`) VALUES
(1, 'Kampas Rem Belakang Honda Beat', 'Motor', 'Baru', 38000, 'Kampas rem belakang untuk penggunaan harian, siap pasang.', 'Tersedia', 'https://placehold.co/600x400?text=Kampas+Rem+Belakang'),
(1, 'Filter Udara Yamaha NMAX', 'Motor', 'Baru', 65000, 'Filter udara pengganti dengan aliran udara optimal.', 'Tersedia', 'https://placehold.co/600x400?text=Filter+Udara+NMAX'),
(1, 'Set Rantai dan Gear Supra X', 'Motor', 'Baru', 185000, 'Paket rantai dan gear depan-belakang, material kuat.', 'Tersedia', 'https://placehold.co/600x400?text=Rantai+Gear'),
(1, 'Shockbreaker Belakang Vario', 'Motor', 'Bekas', 240000, 'Sepasang shockbreaker, fungsi normal dan tidak bocor.', 'Tersedia', 'https://placehold.co/600x400?text=Shockbreaker+Vario'),
(1, 'Spion Lipat Universal Motor', 'Motor', 'Baru', 55000, 'Sepasang spion model lipat dengan ulir universal.', 'Tersedia', 'https://placehold.co/600x400?text=Spion+Motor'),
(1, 'Lampu LED Depan Motor H6', 'Motor', 'Baru', 89000, 'Lampu LED terang dengan konsumsi daya rendah.', 'Tersedia', 'https://placehold.co/600x400?text=Lampu+LED+Motor'),
(1, 'Ban Tubeless 80/90-14', 'Motor', 'Baru', 275000, 'Ban tubeless baru untuk motor matic ring 14.', 'Tersedia', 'https://placehold.co/600x400?text=Ban+Tubeless'),
(1, 'Handle Rem CNC Universal', 'Motor', 'Baru', 72000, 'Set tuas rem aluminium CNC, nyaman digenggam.', 'Tersedia', 'https://placehold.co/600x400?text=Handle+Rem'),
(1, 'Radiator Motor 150cc', 'Motor', 'Bekas', 320000, 'Radiator bekas pakai, sirip utuh dan tidak bocor.', 'Tersedia', 'https://placehold.co/600x400?text=Radiator+Motor'),
(1, 'Filter Oli Motor Matic', 'Motor', 'Baru', 28000, 'Filter oli pengganti untuk servis rutin.', 'Tersedia', 'https://placehold.co/600x400?text=Filter+Oli+Motor'),
(1, 'Kampas Kopling Suzuki Satria', 'Motor', 'Baru', 98000, 'Satu set kampas kopling dengan daya cengkeram baik.', 'Tersedia', 'https://placehold.co/600x400?text=Kampas+Kopling'),
(1, 'CDI Racing Motor Bebek', 'Motor', 'Bekas', 175000, 'CDI racing kondisi normal, cocok untuk motor bebek.', 'Tersedia', 'https://placehold.co/600x400?text=CDI+Racing'),
(1, 'Throttle Body Vario 125', 'Motor', 'Bekas', 390000, 'Throttle body copotan, sudah dibersihkan dan siap digunakan.', 'Tersedia', 'https://placehold.co/600x400?text=Throttle+Body'),
(1, 'Jok Motor Matic Anti Slip', 'Motor', 'Baru', 155000, 'Jok pengganti dengan bahan anti slip dan jahitan rapi.', 'Tersedia', 'https://placehold.co/600x400?text=Jok+Motor'),
(1, 'Windshield Touring Motor', 'Motor', 'Baru', 210000, 'Windshield bening untuk kenyamanan berkendara jarak jauh.', 'Tersedia', 'https://placehold.co/600x400?text=Windshield'),
(1, 'Knalpot Harian Motor 150cc', 'Motor', 'Bekas', 425000, 'Knalpot harian suara halus, kondisi terawat.', 'Tersedia', 'https://placehold.co/600x400?text=Knalpot+Motor'),
(1, 'Footstep Belakang Motor', 'Motor', 'Baru', 46000, 'Footstep boncenger universal, material kokoh.', 'Tersedia', 'https://placehold.co/600x400?text=Footstep'),
(1, 'Speedometer Digital Universal', 'Motor', 'Baru', 265000, 'Panel meter digital dengan indikator kecepatan dan bahan bakar.', 'Tersedia', 'https://placehold.co/600x400?text=Speedometer'),
(1, 'Bearing Roda Motor 6202', 'Motor', 'Baru', 32000, 'Bearing roda presisi untuk putaran halus dan stabil.', 'Tersedia', 'https://placehold.co/600x400?text=Bearing+Motor'),
(1, 'Aki Motor 5Ah Maintenance Free', 'Motor', 'Baru', 215000, 'Aki kering 5Ah, praktis tanpa perawatan rutin.', 'Tersedia', 'https://placehold.co/600x400?text=Aki+Motor'),
(1, 'Kampas Rem Mobil Avanza', 'Mobil', 'Baru', 185000, 'Kampas rem depan untuk pengereman nyaman dan minim debu.', 'Tersedia', 'https://placehold.co/600x400?text=Kampas+Rem+Mobil'),
(1, 'Filter Udara Toyota Innova', 'Mobil', 'Baru', 95000, 'Filter udara mesin untuk menjaga performa dan efisiensi.', 'Tersedia', 'https://placehold.co/600x400?text=Filter+Udara+Mobil'),
(1, 'Wiper Mobil 16 dan 24 Inch', 'Mobil', 'Baru', 78000, 'Sepasang wiper universal dengan sapuan bersih.', 'Tersedia', 'https://placehold.co/600x400?text=Wiper+Mobil'),
(1, 'Lampu LED H4 Mobil', 'Mobil', 'Baru', 195000, 'Sepasang lampu LED H4 dengan pemasangan plug and play.', 'Tersedia', 'https://placehold.co/600x400?text=Lampu+LED+Mobil'),
(1, 'Filter Oli Honda Jazz', 'Mobil', 'Baru', 42000, 'Filter oli baru untuk perawatan mesin berkala.', 'Tersedia', 'https://placehold.co/600x400?text=Filter+Oli+Mobil'),
(1, 'Shockbreaker Depan Mobilio', 'Mobil', 'Bekas', 680000, 'Sepasang shockbreaker copotan kondisi baik dan tidak bocor.', 'Tersedia', 'https://placehold.co/600x400?text=Shockbreaker+Mobil'),
(1, 'Karet Karpet Mobil Universal', 'Mobil', 'Baru', 145000, 'Set karpet dasar mudah dibersihkan untuk berbagai tipe mobil.', 'Tersedia', 'https://placehold.co/600x400?text=Karpet+Mobil'),
(1, 'Cover Jok Mobil 5 Seater', 'Mobil', 'Baru', 385000, 'Sarung jok lima penumpang, bahan kuat dan mudah dipasang.', 'Tersedia', 'https://placehold.co/600x400?text=Cover+Jok+Mobil'),
(1, 'Klakson Keong 12V', 'Mobil', 'Baru', 115000, 'Sepasang klakson keong dengan suara lantang.', 'Tersedia', 'https://placehold.co/600x400?text=Klakson+Mobil'),
(1, 'Kamera Parkir Mundur', 'Mobil', 'Baru', 175000, 'Kamera parkir tahan air dengan tampilan sudut lebar.', 'Tersedia', 'https://placehold.co/600x400?text=Kamera+Parkir'),
(1, 'Aki Mobil 45Ah', 'Mobil', 'Baru', 920000, 'Aki mobil 45Ah dengan garansi toko tiga bulan.', 'Tersedia', 'https://placehold.co/600x400?text=Aki+Mobil'),
(1, 'Belt Alternator Mobil', 'Mobil', 'Baru', 135000, 'Belt alternator baru, lentur dan tahan panas.', 'Tersedia', 'https://placehold.co/600x400?text=Belt+Alternator'),
(1, 'Busi Mobil Platinum 4 Buah', 'Mobil', 'Baru', 245000, 'Paket empat busi platinum untuk pembakaran optimal.', 'Tersedia', 'https://placehold.co/600x400?text=Busi+Mobil'),
(1, 'Karet Wiper Belakang', 'Mobil', 'Baru', 35000, 'Karet wiper belakang pengganti, pemasangan mudah.', 'Tersedia', 'https://placehold.co/600x400?text=Wiper+Belakang'),
(1, 'Sensor Oksigen Mobil', 'Mobil', 'Bekas', 285000, 'Sensor oksigen copotan, sudah diuji dan berfungsi normal.', 'Tersedia', 'https://placehold.co/600x400?text=Sensor+Oksigen'),
(1, 'Spion Elektrik Mobil Kanan', 'Mobil', 'Bekas', 475000, 'Spion elektrik kanan kondisi baik, warna hitam.', 'Tersedia', 'https://placehold.co/600x400?text=Spion+Mobil'),
(1, 'Radiator Coolant 1 Liter', 'Mobil', 'Baru', 48000, 'Cairan pendingin radiator siap pakai untuk mobil.', 'Tersedia', 'https://placehold.co/600x400?text=Coolant'),
(1, 'Kampas Kopling Mobil Carry', 'Mobil', 'Baru', 325000, 'Set kampas kopling mobil untuk penggantian berkala.', 'Tersedia', 'https://placehold.co/600x400?text=Kopling+Mobil'),
(1, 'Bohlam Sein Mobil T20', 'Mobil', 'Baru', 25000, 'Bohlam sein pengganti dengan cahaya terang.', 'Tersedia', 'https://placehold.co/600x400?text=Bohlam+Sein'),
(1, 'Kunci Roda Palang 4', 'Lainnya', 'Baru', 85000, 'Kunci roda baja kuat untuk kebutuhan darurat di jalan.', 'Tersedia', 'https://placehold.co/600x400?text=Kunci+Roda'),
(1, 'Pompa Angin Elektrik Portable', 'Lainnya', 'Baru', 235000, 'Pompa ban elektrik ringkas dengan pengukur tekanan digital.', 'Tersedia', 'https://placehold.co/600x400?text=Pompa+Angin'),
(1, 'Toolkit Mekanik 46 pcs', 'Lainnya', 'Baru', 295000, 'Set perkakas lengkap untuk perawatan kendaraan rumahan.', 'Tersedia', 'https://placehold.co/600x400?text=Toolkit'),
(1, 'Dashcam Full HD', 'Lainnya', 'Baru', 475000, 'Dashcam Full HD dengan layar dan perekaman loop.', 'Tersedia', 'https://placehold.co/600x400?text=Dashcam'),
(1, 'Helm Half Face Retro', 'Lainnya', 'Baru', 285000, 'Helm half face bergaya retro dengan kaca bening.', 'Tersedia', 'https://placehold.co/600x400?text=Helm+Retro'),
(1, 'Cover Mobil Outdoor', 'Lainnya', 'Baru', 310000, 'Cover pelindung kendaraan dari debu dan cuaca untuk pemakaian luar ruang.', 'Tersedia', 'https://placehold.co/600x400?text=Cover+Mobil'),
(1, 'Car Audio Bluetooth 1 DIN', 'Lainnya', 'Bekas', 320000, 'Head unit Bluetooth bekas pakai, semua fungsi normal.', 'Tersedia', 'https://placehold.co/600x400?text=Car+Audio');
