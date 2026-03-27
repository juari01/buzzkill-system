ALTER TABLE `customer` ADD `zone_id` INT(10) unsigned AFTER `folder_id`,
ADD CONSTRAINT `customer_ibfk_2` FOREIGN KEY (`zone_id`) REFERENCES `zone` (`zone_id`);