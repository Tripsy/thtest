#4
CREATE TABLE `account_token`
(
    `id`         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    BIGINT UNSIGNED NOT NULL,
    `ident`      CHAR(36)        NOT NULL UNIQUE,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `metadata`   JSON                     DEFAULT NULL COMMENT 'Fingerprinting data',
    `used_at`    TIMESTAMP       NULL     DEFAULT NULL,
    `expire_at`  TIMESTAMP       NOT NULL,
    INDEX `IDX_account_token_user_id` (`user_id`),
    INDEX `IDX_account_token_ident` (`ident`),
    CONSTRAINT `FK_account_token_user_id`
        FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
            ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci
    COMMENT ='Stores `ident` for account tokens to manage token revocation';
