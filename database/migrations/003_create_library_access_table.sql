CREATE TABLE IF NOT EXISTS `library_access`
(
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `owner_id`        INT      NOT NULL,
    `granted_user_id` INT      NOT NULL,
    `created_at`      DATETIME NOT NULL DEFAULT NOW(),
    CONSTRAINT `fk_library_access_owner_id`
        FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`)
            ON DELETE CASCADE,
    CONSTRAINT `fk_library_access_granted_user_id`
        FOREIGN KEY (`granted_user_id`) REFERENCES `users` (`id`)
            ON DELETE CASCADE,
    UNIQUE KEY `uq_library_access` (`owner_id`, `granted_user_id`)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;
