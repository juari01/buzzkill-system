CREATE TABLE `customer_payment` (
  `payment_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `created` timestamp NULL DEFAULT current_timestamp(),
  `updated` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `job_id` int(10) unsigned NOT NULL,
  `profile_id` int(10) unsigned NOT NULL,
  `amount` decimal(8,2) DEFAULT NULL,
  PRIMARY KEY (`payment_id`),
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  KEY `job_id` (`job_id`),
  KEY `profile_id` (`profile_id`),
  CONSTRAINT `customer_payment_ibfk_1` FOREIGN KEY (`profile_id`) REFERENCES `customer_payment_profile` (`profile_id`),
  CONSTRAINT `customer_payment_ibfk_2` FOREIGN KEY (`job_id`) REFERENCES `job` (`job_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;