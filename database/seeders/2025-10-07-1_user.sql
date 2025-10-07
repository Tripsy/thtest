INSERT INTO `user` (`name`, `email`, `password`, `role`, `created_at`)
VALUES
    (
        'Admin User',
        'admin@example.com',
        '$2y$10$NJJAR/EhS0oYt05ZariVpumnpthKAbFfnq5Z5VNnmkw/vypKtEAU.',
        'admin',
        NOW()
    );
