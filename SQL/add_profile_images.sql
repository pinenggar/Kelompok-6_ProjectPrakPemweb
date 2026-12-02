USE `marketplace_sparepart`;

ALTER TABLE `users`
  ADD COLUMN `foto_profil` varchar(500) NOT NULL DEFAULT '' AFTER `alamat`,
  ADD COLUMN `foto_sampul` varchar(500) NOT NULL DEFAULT '' AFTER `foto_profil`;
