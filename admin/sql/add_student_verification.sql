-- Migration script to add student verification columns to tbl_ui_login
ALTER TABLE `tbl_ui_login` ADD COLUMN `student_id` VARCHAR(50) NULL AFTER `uname`;
ALTER TABLE `tbl_ui_login` ADD UNIQUE INDEX `student_id_unique` (`student_id`);
ALTER TABLE `tbl_ui_login` ADD COLUMN `is_verified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`;
