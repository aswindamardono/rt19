CREATE TABLE IF NOT EXISTS `tb_pengunjung` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipe` enum('guest','login') NOT NULL DEFAULT 'guest',
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `halaman` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tipe_tanggal` (`tipe`, `tanggal`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
