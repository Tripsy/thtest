#2
CREATE TABLE `user`
(
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(255)             NOT NULL,
    `email`      VARCHAR(255)             NOT NULL UNIQUE,
    `password`   VARCHAR(255)             NOT NULL,
    `role`       ENUM ('client', 'admin') NOT NULL DEFAULT 'client',
    `created_at` TIMESTAMP                NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP                NULL     DEFAULT NULL,
    `deleted_at` TIMESTAMP                NULL     DEFAULT NULL,
    INDEX `IDX_user_email` (`email`)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;
