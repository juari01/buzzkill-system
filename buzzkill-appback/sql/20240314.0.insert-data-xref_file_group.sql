--
-- Insert data to `xref_file_group` to access file as admin
--

INSERT INTO `xref_file_group` (`created`, `updated`, `file_id`, `group_id`, `access`) VALUES (current_timestamp(), current_timestamp(), '0', '1', 'R')