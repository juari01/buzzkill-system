CREATE TABLE `customer_payment_profile` (
  `profile_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `created` timestamp NULL DEFAULT current_timestamp(),
  `updated` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `customer_id` int(10) unsigned NOT NULL,
  `type` varchar(16) DEFAULT NULL,
  `last_four` char(4) DEFAULT NULL,
  `expire` char(6) DEFAULT NULL,
  PRIMARY KEY (`profile_id`),
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `customer_payment_profile_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;