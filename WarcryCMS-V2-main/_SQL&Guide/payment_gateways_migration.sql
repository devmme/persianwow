-- Payment gateway tables for multi-gateway coin purchases

CREATE TABLE IF NOT EXISTS `payment_orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `account` int unsigned NOT NULL,
  `gateway` varchar(32) NOT NULL,
  `coins` int unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(8) NOT NULL DEFAULT 'IRT',
  `status` tinyint unsigned NOT NULL DEFAULT 0,
  `authority` varchar(64) DEFAULT NULL,
  `ref_id` varchar(64) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `account` (`account`),
  KEY `authority` (`authority`),
  KEY `status` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `zarinpal_logs` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `account` int NOT NULL,
  `order_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `ref_id` varchar(64) NOT NULL,
  `query_string` text NOT NULL,
  `text` text NOT NULL,
  `type` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `idpay_logs` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `account` int NOT NULL,
  `order_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `ref_id` varchar(64) NOT NULL,
  `query_string` text NOT NULL,
  `text` text NOT NULL,
  `type` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `nextpay_logs` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `account` int NOT NULL,
  `order_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `ref_id` varchar(64) NOT NULL,
  `query_string` text NOT NULL,
  `text` text NOT NULL,
  `type` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;
