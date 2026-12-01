USE `marketplace_sparepart`;

CREATE TABLE IF NOT EXISTS `remember_tokens` (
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
