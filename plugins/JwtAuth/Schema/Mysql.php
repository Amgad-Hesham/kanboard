<?php

namespace Kanboard\Plugin\JwtAuth\Schema;

use PDO;

const VERSION = 1;

/**
 * MySQL Schema for JWT Authentication Plugin
 */
function version_1(PDO $pdo)
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS jwt_refresh_tokens (
            id INT NOT NULL AUTO_INCREMENT,
            user_id INT NOT NULL,
            refresh_token VARCHAR(255) NOT NULL,
            expires_at BIGINT NOT NULL,
            created_at BIGINT NOT NULL,
            last_used_at BIGINT DEFAULT NULL,
            revoked TINYINT(1) DEFAULT 0,
            ip_address VARCHAR(45) DEFAULT NULL,
            user_agent VARCHAR(255) DEFAULT NULL,
            PRIMARY KEY (id),
            INDEX idx_refresh_token (refresh_token),
            INDEX idx_user_id (user_id),
            INDEX idx_expires_at (expires_at),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci
    ");
}
