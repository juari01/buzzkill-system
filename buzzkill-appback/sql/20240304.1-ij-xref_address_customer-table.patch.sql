--
-- Create cross reference table `customer_andress` and `customers`
--
CREATE TABLE `xref_address_customer` (
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `address_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  KEY `address_id` (`address_id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `xref_address_customer_ibfk_1` FOREIGN KEY (`address_id`) REFERENCES `customer_address` (`address_id`),
  CONSTRAINT `xref_address_customer_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;