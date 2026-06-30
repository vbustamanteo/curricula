drop table if exists `escuela`;
drop table if exists `facultad`;

create table `facultad`
(
    `fac_id` INT AUTO_INCREMENT PRIMARY KEY,
    `fac_vccodigo` VARCHAR(2) NOT NULL,
    `fac_vcnombre` VARCHAR(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

create table `escuela`
(
    `esc_id` INT AUTO_INCREMENT PRIMARY KEY,
    `esc_vccodigo` VARCHAR(1) NOT NULL,
    `esc_vcnombre` VARCHAR(64) NOT NULL,
    `fac_id` INT NOT NULL,
    FOREIGN KEY (`fac_id`) REFERENCES `facultad`(`fac_id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT IGNORE INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) 
VALUES ('usuario', 1, 'Usuario Estándar', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());
