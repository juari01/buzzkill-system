INSERT INTO `group` (`group_id`, `created`, `updated`, `active`, `group`) VALUES
(1, '2021-06-06 21:54:07', '2022-11-08 04:57:15', 1, 'Admins');

INSERT INTO `security` (`security_id`, `created`, `updated`, `active`, `code`, `name`, `description`) VALUES
(1, '2021-06-06 21:45:02', '2021-06-06 21:45:02', 1, 'admin', 'Admin', 'Full application access.');

INSERT INTO `user` (`user_id`, `created`, `updated`, `username`, `first_name`, `last_name`, `email`, `password`, `active`, `last_login`, `hash`) VALUES
(1, '2021-06-06 21:46:25', '2023-10-25 15:17:37', 'hwadmin', 'Hyperion', 'Admin', 'nick.coons@hyperionworks.com', '$2y$10$Q9x.qPkzr7layQSjC2nJlOkf23aZVVL5k0Y2s18Rgar2igU9qqMIK', 1, '2023-10-25 17:17:37', '5d713fe55b6bb39ff6915cc1df0d663a');

INSERT INTO `xref_group_security` (`created`, `updated`, `group_id`, `security_id`) VALUES
('2021-06-06 21:54:46', '2021-06-06 21:54:46', 1, 1);


INSERT INTO `xref_user_group` (`created`, `user_id`, `group_id`, `updated`) VALUES
('2021-06-06 21:54:21', 1, 1, '2021-06-06 21:54:21');


INSERT INTO `state` (`state_id`, `created`, `updated`, `state`, `state_abbr`) VALUES
(1, '2022-09-21 13:16:25', '2022-09-21 13:16:25', 'Florida', 'FL'),
(2, '2022-09-21 16:11:31', '2022-09-21 16:11:31', 'Oklahoma', 'Okl');

INSERT INTO `xref_folder_group` (`created`, `updated`, `folder_id`, `group_id`, `access`) VALUES
('2023-01-14 09:27:04', '2023-01-17 14:30:12', 1, 1, 'R');

INSERT INTO `file_folder` (`folder_id`, `created`, `updated`, `parent_id`, `name`) VALUES
(913, '2024-02-02 11:12:19', '2024-02-02 11:12:19', 0, 'customer'),
(914, '2024-02-02 11:12:34', '2024-02-02 11:12:34', 0, 'property');

INSERT INTO `folder_path` (`path_id`, `created`, `updated`, `name`, `folder_id`) VALUES
(1, '2023-04-03 12:20:26', '2024-02-02 11:12:57', 'Customer', 913),
(2, '2023-04-10 13:12:07', '2024-02-02 13:14:07', 'Property', 914);
