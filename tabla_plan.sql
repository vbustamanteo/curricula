drop table if exists `plan`;

create table `plan`
(
    `pla_id` INT AUTO_INCREMENT PRIMARY KEY,
    `esc_id` INT NOT NULL,
    `pla_vcanio` VARCHAR(4) NOT NULL,
    `pla_icreditos` INT NOT NULL DEFAULT 0,
    FOREIGN KEY (`esc_id`) REFERENCES `escuela`(`esc_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
