CREATE TABLE IF NOT EXISTS `books`
(
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT          NOT NULL,
    `title`      VARCHAR(500) NOT NULL,
    `content`    LONGTEXT     NOT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT NOW(),
    `updated_at` DATETIME     NOT NULL DEFAULT NOW() ON UPDATE NOW(),
    `deleted_at` DATETIME     NULL DEFAULT NULL,
    CONSTRAINT `fk_books_user_id`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
            ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE INDEX `idx_books_user_id` ON `books` (`user_id`);
CREATE INDEX `idx_books_deleted_at` ON `books` (`deleted_at`);
