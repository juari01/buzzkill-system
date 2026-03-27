CREATE TABLE `notification` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `message` text,
  `setby_user_id` int(10) NOT NULL DEFAULT '0',
  `setfor_user_id` int(10) NOT NULL DEFAULT '0',
  `read` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`notification_id`),
  KEY (`created`),
  KEY (`updated`),
  KEY (`setby_user_id`),
  KEY (`setfor_user_id`),
  KEY (`read`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;