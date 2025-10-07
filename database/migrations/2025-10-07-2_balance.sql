#3
CREATE TABLE `balance`
(
    `id`               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`          BIGINT UNSIGNED          NOT NULL,
    `amount`           DECIMAL(18, 2) UNSIGNED  NOT NULL,
    `transaction_type` ENUM ('credit', 'debit') NOT NULL,
    `currency`         CHAR(3)                  NOT NULL DEFAULT 'USD',
    `reference`        VARCHAR(64)                       DEFAULT NULL,
    `created_at`       TIMESTAMP                NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `deleted_at`       TIMESTAMP                NULL     DEFAULT NULL,
    INDEX `IDX_balance_user_id` (`user_id`),
    INDEX `IDX_balance_created_at` (`created_at`),
    INDEX `IDX_balance_reference` (`reference`),
    CONSTRAINT `FK_balance_user_id`
        FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
            ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;
