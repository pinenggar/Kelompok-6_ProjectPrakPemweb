USE `marketplace_sparepart`;

ALTER TABLE `users`
  ADD COLUMN `alamat` varchar(255) NOT NULL DEFAULT '' AFTER `no_wa`;
