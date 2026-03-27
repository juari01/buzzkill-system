CREATE TABLE `xref_job_chemical` (
  `created` timestamp NULL DEFAULT current_timestamp(),
  `updated` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `job_id` int(10) unsigned NOT NULL,
  `chemical_id` int(10) unsigned NOT NULL,
  `quantity` int(10) DEFAULT NULL,
  KEY `created` (`created`),
  KEY `updated` (`updated`),
  KEY `job_id`  (`job_id`),
  KEY `chemical_id` (`chemical_id`),
  KEY `quantity` (`quantity`),
  CONSTRAINT `xref_job_chemical_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `job` (`job_id`),
  CONSTRAINT `xref_job_chemical_ibfk_2` FOREIGN KEY (`chemical_id`) REFERENCES `chemical` (`chemical_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci