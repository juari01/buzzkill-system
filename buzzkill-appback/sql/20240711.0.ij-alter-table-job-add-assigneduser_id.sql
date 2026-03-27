ALTER TABLE `job` ADD `assigneduser_id` INT(10) unsigned AFTER `service_id`,
ADD CONSTRAINT `job_ibfk_4` FOREIGN KEY (`assigneduser_id`) REFERENCES `user` (`user_id`);