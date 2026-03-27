CREATE TABLE `xref_service_chemical` (
  `created` timestamp NULL DEFAULT current_timestamp(),
  `updated` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `service_id` int(10) unsigned NOT NULL,
  `chemical_id` int(10) unsigned NOT NULL,
  `quantity` int(10) DEFAULT NULL,
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  KEY `service_id` (`service_id`),
  KEY `chemical_id` (`chemical_id`),
  KEY `quantity` (`quantity`),
  CONSTRAINT `xref_service_chemical_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`),
  CONSTRAINT `xref_service_chemical_ibfk_2` FOREIGN KEY (`chemical_id`) REFERENCES `chemical` (`chemical_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci