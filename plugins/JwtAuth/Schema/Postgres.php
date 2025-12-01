<?php

namespace Kanboard\Plugin\JwtAuth\Schema;

use PDO;

const VERSION = 1;

/**
 * PostgreSQL Schema for JWT Authentication Plugin
 */
function version_1(PDO $pdo)
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS jwt_refresh_tokens (
            id SERIAL PRIMARY KEY,
            user_id INTEGER NOT NULL,
            refresh_token VARCHAR(255) NOT NULL,
            expires_at BIGINT NOT NULL,
            created_at BIGINT NOT NULL,
            last_used_at BIGINT DEFAULT NULL,
            revoked SMALLINT DEFAULT 0,
            ip_address VARCHAR(45) DEFAULT NULL,
            user_agent VARCHAR(255) DEFAULT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_jwt_refresh_token ON jwt_refresh_tokens(refresh_token)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_jwt_user_id ON jwt_refresh_tokens(user_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_jwt_expires_at ON jwt_refresh_tokens(expires_at)");
}
