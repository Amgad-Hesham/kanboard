<?php

namespace Kanboard\Plugin\JwtAuth\Helper;

use Kanboard\Core\Base;

/**
 * JWT Helper - Handles JWT token encoding and decoding
 *
 * Implements JWT (JSON Web Tokens) with HMAC-SHA256 signing
 * following RFC 7519 specifications.
 *
 * @package Kanboard\Plugin\JwtAuth\Helper
 */
class JwtHelper extends Base
{
    /**
     * JWT secret key from environment or config
     */
    const DEFAULT_SECRET = 'change-this-secret-key-in-production';

    /**
     * Supported algorithms
     */
    const ALGORITHM_HS256 = 'HS256';

    /**
     * Get JWT secret from environment or config
     *
     * @return string
     */
    private function getSecret()
    {
        // Try environment variable first
        $secret = getenv('JWT_SECRET');
        
        if (empty($secret)) {
            // Try config constant
            $secret = defined('JWT_SECRET') ? JWT_SECRET : null;
        }

        if (empty($secret)) {
            // Fall back to default (should be changed in production)
            $secret = self::DEFAULT_SECRET;
        }

        return $secret;
    }

    /**
     * Base64 URL encode
     *
     * @param  string $data
     * @return string
     */
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Base64 URL decode
     *
     * @param  string $data
     * @return string
     */
    private function base64UrlDecode($data)
    {
        $remainder = strlen($data) % 4;
        
        if ($remainder) {
            $padlen = 4 - $remainder;
            $data .= str_repeat('=', $padlen);
        }

        return base64_decode(strtr($data, '-_', '+/'));
    }

    /**
     * Generate JWT token
     *
     * @param  array   $payload    Token payload (claims)
     * @param  int     $expiration Expiration time in seconds from now
     * @param  string  $algorithm  Signing algorithm (default: HS256)
     * @return string  JWT token
     */
    public function encode(array $payload, $expiration = 900, $algorithm = self::ALGORITHM_HS256)
    {
        $now = time();
        
        // Add standard JWT claims
        $payload['iat'] = $now;                    // Issued at
        $payload['exp'] = $now + $expiration;      // Expiration
        $payload['iss'] = $this->getIssuer();      // Issuer
        
        // Create header
        $header = array(
            'typ' => 'JWT',
            'alg' => $algorithm
        );

        // Encode header and payload
        $headerEncoded = $this->base64UrlEncode(json_encode($header));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));

        // Create signature
        $signature = $this->sign($headerEncoded . '.' . $payloadEncoded, $algorithm);

        // Return complete JWT
        return $headerEncoded . '.' . $payloadEncoded . '.' . $signature;
    }

    /**
     * Decode and validate JWT token
     *
     * @param  string $token     JWT token
     * @param  string $algorithm Expected algorithm
     * @return array|null        Decoded payload or null if invalid
     */
    public function decode($token, $algorithm = self::ALGORITHM_HS256)
    {
        // Split token into parts
        $parts = explode('.', $token);
        
        if (count($parts) !== 3) {
            return null;
        }

        list($headerEncoded, $payloadEncoded, $signature) = $parts;

        // Decode header
        $header = json_decode($this->base64UrlDecode($headerEncoded), true);
        
        if (!$header || !isset($header['alg'])) {
            return null;
        }

        // Verify algorithm
        if ($header['alg'] !== $algorithm) {
            return null;
        }

        // Verify signature
        $expectedSignature = $this->sign($headerEncoded . '.' . $payloadEncoded, $algorithm);
        
        if (!hash_equals($expectedSignature, $signature)) {
            return null;
        }

        // Decode payload
        $payload = json_decode($this->base64UrlDecode($payloadEncoded), true);
        
        if (!$payload) {
            return null;
        }

        // Check expiration
        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return null;
        }

        // Check issuer
        if (isset($payload['iss']) && $payload['iss'] !== $this->getIssuer()) {
            return null;
        }

        return $payload;
    }

    /**
     * Sign data with specified algorithm
     *
     * @param  string $data      Data to sign
     * @param  string $algorithm Algorithm to use
     * @return string            Signature
     */
    private function sign($data, $algorithm)
    {
        switch ($algorithm) {
            case self::ALGORITHM_HS256:
                $signature = hash_hmac('sha256', $data, $this->getSecret(), true);
                return $this->base64UrlEncode($signature);
            
            default:
                throw new \RuntimeException('Unsupported JWT algorithm: ' . $algorithm);
        }
    }

    /**
     * Get issuer for JWT tokens
     *
     * @return string
     */
    private function getIssuer()
    {
        // Try to get from config
        if (defined('JWT_ISSUER')) {
            return JWT_ISSUER;
        }

        // Default to application name
        return 'Kanboard';
    }

    /**
     * Generate access token
     * Short-lived token for API access (default: 15 minutes)
     *
     * @param  int   $userId      User ID
     * @param  string $username   Username
     * @param  string $role       User role
     * @return string             JWT access token
     */
    public function generateAccessToken($userId, $username, $role)
    {
        $expiration = defined('JWT_ACCESS_TOKEN_EXPIRATION') ? JWT_ACCESS_TOKEN_EXPIRATION : 900; // 15 minutes
        
        $payload = array(
            'sub' => $userId,           // Subject (user ID)
            'username' => $username,
            'role' => $role,
            'type' => 'access'
        );

        return $this->encode($payload, $expiration);
    }

    /**
     * Generate refresh token
     * Long-lived token for obtaining new access tokens (default: 7 days)
     *
     * @param  int   $userId    User ID
     * @return string           Random refresh token
     */
    public function generateRefreshToken($userId)
    {
        // Refresh tokens are stored in database and should be cryptographically random
        // They are NOT JWTs - they're random strings used to look up in the database
        return bin2hex(random_bytes(32)); // 64 character hex string
    }

    /**
     * Validate access token and return payload
     *
     * @param  string $token JWT access token
     * @return array|null    Payload or null if invalid
     */
    public function validateAccessToken($token)
    {
        $payload = $this->decode($token);
        
        if (!$payload || !isset($payload['type']) || $payload['type'] !== 'access') {
            return null;
        }

        return $payload;
    }

    /**
     * Extract token from Authorization header
     *
     * @param  string|null $authHeader Authorization header value
     * @return string|null             Token or null
     */
    public function extractTokenFromHeader($authHeader)
    {
        if (empty($authHeader)) {
            return null;
        }

        // Expected format: "Bearer <token>"
        if (preg_match('/Bearer\s+(.+)/i', $authHeader, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
