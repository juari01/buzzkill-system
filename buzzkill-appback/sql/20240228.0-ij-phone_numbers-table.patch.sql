--
-- Create `phone_type`
--
CREATE TABLE `phone_type` (
  `type_id` int(10) UNSIGNED NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `name` varchar(64) DEFAULT NULL,
  PRIMARY KEY (`type_id`),
  KEY `created` (`created`),
  KEY `updated` (`updated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Insert data on `phone_type`
--
INSERT INTO `phone_type` (`type_id`, `created`, `updated`, `name`) VALUES (1, current_timestamp(), current_timestamp(), 'Home');
INSERT INTO `phone_type` (`type_id`, `created`, `updated`, `name`) VALUES (2, current_timestamp(), current_timestamp(), 'Work');
INSERT INTO `phone_type` (`type_id`, `created`, `updated`, `name`) VALUES (3, current_timestamp(), current_timestamp(), 'Mobile');
INSERT INTO `phone_type` (`type_id`, `created`, `updated`, `name`) VALUES (4, current_timestamp(), current_timestamp(), 'Fax');
INSERT INTO `phone_type` (`type_id`, `created`, `updated`, `name`) VALUES (5, current_timestamp(), current_timestamp(), 'Other');

--
-- Create `phone_numbers`
--
CREATE TABLE `phone_numbers` (
  `phone_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `phone_number` varchar(64) DEFAULT NULL,
  `type_id` int(10) UNSIGNED NOT NULL,
  `is_sms_authorized` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`phone_id`),
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  CONSTRAINT `phone_customer_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `phone_type` (`type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Create cross reference table `phone_numbers` and `customers`
--
CREATE TABLE `xref_phone_customer` (
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `phone_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  KEY `phone_id` (`phone_id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `xref_phone_customer_ibfk_1` FOREIGN KEY (`phone_id`) REFERENCES `phone_numbers` (`phone_id`),
  CONSTRAINT `xref_phone_customer_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;