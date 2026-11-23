-- Database: marketplace_sparepart
CREATE DATABASE IF NOT EXISTS `marketplace_sparepart` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `marketplace_sparepart`;

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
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

INSERT INTO `users` (`id_user`, `username`, `no_wa`, `password`) VALUES
(1, 'budi', '081234567890', '$2y$10$RVRNpNI/gJcMTxcTgJTgbeM9I9Q5.NPYCGtxY/sw8PqzW8SHHzl76');

INSERT INTO `sparepart` (`id_user`, `nama_sparepart`, `kategori`, `kondisi`, `harga`, `deskripsi`, `status`, `gambar_url`) VALUES
(1, 'Kampas Rem Depan Motor Matic', 'Motor', 'Baru', 45000, 'Kampas rem cakram depan, cocok untuk Vario/Beat/Scoopy.', 'Tersedia', 'https://placehold.co/600x400?text=Kampas+Rem'),
(1, 'Busi Iridium Mobil', 'Mobil', 'Baru', 120000, 'Busi iridium tahan lama, 1 set isi 4.', 'Tersedia', 'https://placehold.co/600x400?text=Busi+Iridium'),
(1, 'Velg Racing Bekas Ring 15', 'Mobil', 'Bekas', 1500000, 'Velg racing 4 buah, kondisi 90%, tanpa bengkok.', 'Tersedia', 'https://placehold.co/600x400?text=Velg+Racing'),
(1, 'Aki Kering 12V', 'Lainnya', 'Baru', 350000, 'Aki kering maintenance free, bisa untuk motor besar & genset kecil.', 'Terjual', 'https://placehold.co/600x400?text=Aki+Kering');
