ALTER TABLE `customer` CHANGE `name` `first_name` varchar(128);

ALTER TABLE `customer` ADD `last_name` VARCHAR(128) NULL DEFAULT NULL AFTER `first_name`;