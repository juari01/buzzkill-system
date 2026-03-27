CREATE TABLE `customer_refund` (
  `refund_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `created` timestamp NULL DEFAULT current_timestamp(),
  `updated` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `payment_id` int(10) unsigned NOT NULL,
  `amount` decimal(8,2) DEFAULT NULL,
  PRIMARY KEY (`refund_id`),
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  KEY `payment_id` (`payment_id`),
  CONSTRAINT `customer_refund_ibfk_1` FOREIGN KEY (`payment_id`) REFERENCES `customer_payment` (`payment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;