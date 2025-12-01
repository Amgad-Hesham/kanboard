<?php

namespace Kanboard\Plugin\JwtAuth\Schema;

use PDO;

const VERSION = 1;

/**
 * SQLite Schema for JWT Authentication Plugin
 */
function version_1(PDO $pdo)
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS jwt_refresh_tokens (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            refresh_token TEXT NOT NULL,
            expires_at INTEGER NOT NULL,
            created_at INTEGER NOT NULL,
            last_used_at INTEGER DEFAULT NULL,
            revoked INTEGER DEFAULT 0,
            ip_address TEXT DEFAULT NULL,
            user_agent TEXT DEFAULT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_jwt_refresh_token ON jwt_refresh_tokens(refresh_token)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_jwt_user_id ON jwt_refresh_tokens(user_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_jwt_expires_at ON jwt_refresh_tokens(expires_at)");
}
