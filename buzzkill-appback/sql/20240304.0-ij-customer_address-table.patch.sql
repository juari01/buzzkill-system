--
-- Create table structure `address_type`
--
CREATE TABLE `address_type` (
  `type_id` int(10) UNSIGNED DEFAULT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `name` varchar(64) DEFAULT NULL,
  PRIMARY KEY (`type_id`),
  KEY `created` (`created`),
  KEY `updated` (`updated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Insert data on `address_type`
--
INSERT INTO `address_type` (`type_id`, `created`, `updated`, `name`) VALUES (1, current_timestamp(), current_timestamp(), 'Billing');
INSERT INTO `address_type` (`type_id`, `created`, `updated`, `name`) VALUES (2, current_timestamp(), current_timestamp(), 'Mailing');
INSERT INTO `address_type` (`type_id`, `created`, `updated`, `name`) VALUES (3, current_timestamp(), current_timestamp(), '');

--
-- Create table structure for table `customer_address`
--
CREATE TABLE `customer_address` (
  `address_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `address1` varchar(128) DEFAULT NULL,
  `address2` varchar(128) DEFAULT NULL,
  `city` varchar(128) DEFAULT NULL,
  `state_id` int(10) UNSIGNED NOT NULL,
  `zip` varchar(16) DEFAULT NULL,
  `type_id` int(10) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`address_id`),
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  KEY `state_id` (`state_id`),
  KEY `type_id` (`type_id`),
  CONSTRAINT `customer_address_ibfk_1` FOREIGN KEY (`state_id`) REFERENCES `state` (`state_id`),
  CONSTRAINT `customer_address_ibfk_2` FOREIGN KEY (`type_id`) REFERENCES `address_type` (`type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;