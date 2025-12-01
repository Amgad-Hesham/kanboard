<?php

namespace Kanboard\Plugin\JwtAuth\Model;

use Kanboard\Core\Base;

/**
 * JWT Token Model - Manages refresh tokens in database
 *
 * @package Kanboard\Plugin\JwtAuth\Model
 */
class JwtTokenModel extends Base
{
    /**
     * SQL table name
     *
     * @var string
     */
    const TABLE = 'jwt_refresh_tokens';

    /**
     * Token expiration time (7 days in seconds)
     *
     * @var int
     */
    const EXPIRATION = 604800; // 7 days

    /**
     * Create a new refresh token
     *
     * @param  int    $userId       User ID
     * @param  string $refreshToken Refresh token string
     * @param  string $ipAddress    Client IP address
     * @param  string $userAgent    Client user agent
     * @return bool
     */
    public function create($userId, $refreshToken, $ipAddress = '', $userAgent = '')
    {
        $expiration = defined('JWT_REFRESH_TOKEN_EXPIRATION') ? JWT_REFRESH_TOKEN_EXPIRATION : self::EXPIRATION;
        
        $values = array(
            'user_id' => $userId,
            'refresh_token' => $refreshToken,
            'expires_at' => time() + $expiration,
            'created_at' => time(),
            'revoked' => 0,
            'ip_address' => $ipAddress,
            'user_agent' => substr($userAgent, 0, 255), // Limit to 255 chars
        );

        return $this->db->table(self::TABLE)->insert($values);
    }

    /**
     * Find a refresh token by token string
     *
     * @param  string $refreshToken Refresh token string
     * @return array|null           Token record or null
     */
    public function getByToken($refreshToken)
    {
        return $this->db
            ->table(self::TABLE)
            ->eq('refresh_token', $refreshToken)
            ->eq('revoked', 0)
            ->findOne();
    }

    /**
     * Validate refresh token
     *
     * @param  string $refreshToken Refresh token string
     * @return array|null           Token record if valid, null otherwise
     */
    public function validate($refreshToken)
    {
        $token = $this->getByToken($refreshToken);

        if (empty($token)) {
            return null;
        }

        // Check if token is expired
        if ($token['expires_at'] < time()) {
            // Optionally clean up expired token
            $this->revoke($refreshToken);
            return null;
        }

        return $token;
    }

    /**
     * Revoke a refresh token
     *
     * @param  string $refreshToken Refresh token string
     * @return bool
     */
    public function revoke($refreshToken)
    {
        return $this->db
            ->table(self::TABLE)
            ->eq('refresh_token', $refreshToken)
            ->update(array(
                'revoked' => 1
            ));
    }

    /**
     * Revoke all refresh tokens for a user
     *
     * @param  int $userId User ID
     * @return bool
     */
    public function revokeAllByUser($userId)
    {
        return $this->db
            ->table(self::TABLE)
            ->eq('user_id', $userId)
            ->eq('revoked', 0)
            ->update(array(
                'revoked' => 1
            ));
    }

    /**
     * Get all active refresh tokens for a user
     *
     * @param  int $userId User ID
     * @return array
     */
    public function getAllByUser($userId)
    {
        return $this->db
            ->table(self::TABLE)
            ->eq('user_id', $userId)
            ->eq('revoked', 0)
            ->gte('expires_at', time())
            ->findAll();
    }

    /**
     * Clean up expired and revoked tokens
     * Should be called periodically (e.g., via cron job)
     *
     * @param  int $olderThan Delete tokens older than this timestamp
     * @return bool
     */
    public function cleanup($olderThan = null)
    {
        if ($olderThan === null) {
            // Default: delete tokens expired more than 30 days ago
            $olderThan = time() - (30 * 86400);
        }

        return $this->db
            ->table(self::TABLE)
            ->lt('expires_at', $olderThan)
            ->remove();
    }

    /**
     * Update last used timestamp for a token
     *
     * @param  string $refreshToken Refresh token string
     * @return bool
     */
    public function updateLastUsed($refreshToken)
    {
        return $this->db
            ->table(self::TABLE)
            ->eq('refresh_token', $refreshToken)
            ->update(array(
                'last_used_at' => time()
            ));
    }

    /**
     * Rotate refresh token (revoke old, create new)
     * Provides additional security by limiting token lifetime
     *
     * @param  string $oldToken    Old refresh token
     * @param  string $newToken    New refresh token
     * @param  string $ipAddress   Client IP address
     * @param  string $userAgent   Client user agent
     * @return bool
     */
    public function rotate($oldToken, $newToken, $ipAddress = '', $userAgent = '')
    {
        $token = $this->getByToken($oldToken);

        if (empty($token)) {
            return false;
        }

        // Revoke old token
        $this->revoke($oldToken);

        // Create new token
        return $this->create($token['user_id'], $newToken, $ipAddress, $userAgent);
    }
}
