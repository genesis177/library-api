CREATE TABLE IF NOT EXISTS `users`
(
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `login`         VARCHAR(100) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `token`         VARCHAR(64)  NULL DEFAULT NULL,
    `created_at`    DATETIME     NOT NULL DEFAULT NOW(),
    `updated_at`    DATETIME     NOT NULL DEFAULT NOW() ON UPDATE NOW()
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;
