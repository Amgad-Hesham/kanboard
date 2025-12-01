<?php

namespace Kanboard\Plugin\JwtAuth\Api;

use Kanboard\Core\Base;
use Kanboard\Model\UserModel;

/**
 * JWT API Procedures
 *
 * Provides API endpoints for JWT authentication:
 * - login: Generate access and refresh tokens
 * - refresh: Generate new access token from refresh token
 * - logout: Revoke refresh token
 * - validate: Validate current access token
 *
 * @package Kanboard\Plugin\JwtAuth\Api
 */
class JwtProcedure extends Base
{
    /**
     * Login with username and password
     * Returns access token and refresh token
     *
     * @param  string $username Username
     * @param  string $password Password
     * @return array  Token response with access_token and refresh_token
     * @throws \JsonRPC\Exception\AuthenticationFailureException
     */
    public function login($username, $password)
    {
        // Validate input
        if (empty($username) || empty($password)) {
            throw new \JsonRPC\Exception\AuthenticationFailureException('Username and password are required');
        }

        // Authenticate user with standard authentication
        $user = $this->userModel->getByUsername($username);

        if (empty($user)) {
            // Log failed attempt
            $this->logger->error('JWT login failed: user not found', array('username' => $username));
            throw new \JsonRPC\Exception\AuthenticationFailureException('Invalid credentials');
        }

        // Check if user is active
        if ($user['is_active'] != 1) {
            $this->logger->error('JWT login failed: user inactive', array('username' => $username));
            throw new \JsonRPC\Exception\AuthenticationFailureException('Account is disabled');
        }

        // Check if login form is disabled (LDAP users, etc.)
        if ($user['disable_login_form'] == 1) {
            $this->logger->error('JWT login failed: login form disabled', array('username' => $username));
            throw new \JsonRPC\Exception\AuthenticationFailureException('Password authentication is disabled for this user');
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            // Increment failed login counter
            $this->userLockingModel->incrementFailedLogin($username);
            
            $this->logger->error('JWT login failed: invalid password', array('username' => $username));
            throw new \JsonRPC\Exception\AuthenticationFailureException('Invalid credentials');
        }

        // Check if account is locked
        if ($user['lock_expiration_date'] > time()) {
            $this->logger->error('JWT login failed: account locked', array('username' => $username));
            throw new \JsonRPC\Exception\AuthenticationFailureException('Account is locked');
        }

        // Reset failed login counter on successful authentication
        $this->userLockingModel->resetFailedLogin($username);

        // Generate tokens
        $accessToken = $this->helper->JwtHelper->generateAccessToken(
            $user['id'],
            $user['username'],
            $user['role']
        );

        $refreshToken = $this->helper->JwtHelper->generateRefreshToken($user['id']);

        // Get client information
        $ipAddress = $this->request->getIpAddress();
        $userAgent = $this->request->getHeader('User-Agent') ?: '';

        // Store refresh token in database
        $this->jwtTokenModel->create($user['id'], $refreshToken, $ipAddress, $userAgent);

        // Log successful login
        $this->logger->info('JWT login successful', array(
            'user_id' => $user['id'],
            'username' => $username,
            'ip' => $ipAddress
        ));

        // Return token response
        return array(
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => defined('JWT_ACCESS_TOKEN_EXPIRATION') ? JWT_ACCESS_TOKEN_EXPIRATION : 900,
            'user' => array(
                'id' => $user['id'],
                'username' => $user['username'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            )
        );
    }

    /**
     * Refresh access token using refresh token
     * Returns new access token (and optionally new refresh token)
     *
     * @param  string $refreshToken Refresh token
     * @return array  Token response with new access_token
     * @throws \JsonRPC\Exception\AuthenticationFailureException
     */
    public function refresh($refreshToken)
    {
        // Validate input
        if (empty($refreshToken)) {
            throw new \JsonRPC\Exception\AuthenticationFailureException('Refresh token is required');
        }

        // Validate refresh token from database
        $tokenRecord = $this->jwtTokenModel->validate($refreshToken);

        if (empty($tokenRecord)) {
            $this->logger->error('JWT refresh failed: invalid or expired token');
            throw new \JsonRPC\Exception\AuthenticationFailureException('Invalid or expired refresh token');
        }

        // Load user
        $user = $this->userModel->getById($tokenRecord['user_id']);

        if (empty($user) || $user['is_active'] != 1) {
            $this->logger->error('JWT refresh failed: user not found or inactive', array('user_id' => $tokenRecord['user_id']));
            throw new \JsonRPC\Exception\AuthenticationFailureException('Invalid refresh token');
        }

        // Generate new access token
        $accessToken = $this->helper->JwtHelper->generateAccessToken(
            $user['id'],
            $user['username'],
            $user['role']
        );

        // Update last used timestamp
        $this->jwtTokenModel->updateLastUsed($refreshToken);

        $response = array(
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'expires_in' => defined('JWT_ACCESS_TOKEN_EXPIRATION') ? JWT_ACCESS_TOKEN_EXPIRATION : 900,
        );

        // Optional: Rotate refresh token for additional security
        if (defined('JWT_ROTATE_REFRESH_TOKEN') && JWT_ROTATE_REFRESH_TOKEN === true) {
            $newRefreshToken = $this->helper->JwtHelper->generateRefreshToken($user['id']);
            $ipAddress = $this->request->getIpAddress();
            $userAgent = $this->request->getHeader('User-Agent') ?: '';

            if ($this->jwtTokenModel->rotate($refreshToken, $newRefreshToken, $ipAddress, $userAgent)) {
                $response['refresh_token'] = $newRefreshToken;
            }
        }

        // Log refresh
        $this->logger->info('JWT token refreshed', array(
            'user_id' => $user['id'],
            'username' => $user['username']
        ));

        return $response;
    }

    /**
     * Logout - revoke refresh token
     *
     * @param  string $refreshToken Refresh token to revoke
     * @return array  Success response
     * @throws \JsonRPC\Exception\AuthenticationFailureException
     */
    public function logout($refreshToken)
    {
        // Validate input
        if (empty($refreshToken)) {
            throw new \JsonRPC\Exception\AuthenticationFailureException('Refresh token is required');
        }

        // Revoke token
        $revoked = $this->jwtTokenModel->revoke($refreshToken);

        if (!$revoked) {
            $this->logger->warning('JWT logout: token not found', array('token' => substr($refreshToken, 0, 10) . '...'));
        } else {
            $this->logger->info('JWT logout successful');
        }

        return array(
            'success' => true,
            'message' => 'Logged out successfully'
        );
    }

    /**
     * Validate current access token
     * Returns user information if token is valid
     *
     * @return array User information
     * @throws \JsonRPC\Exception\AuthenticationFailureException
     */
    public function validate()
    {
        // Extract token from request
        $authHeader = $this->request->getHeader('Authorization');
        
        if (empty($authHeader)) {
            throw new \JsonRPC\Exception\AuthenticationFailureException('Authorization header is required');
        }

        $token = $this->helper->JwtHelper->extractTokenFromHeader($authHeader);

        if (empty($token)) {
            throw new \JsonRPC\Exception\AuthenticationFailureException('Invalid authorization header format');
        }

        // Validate token
        $payload = $this->helper->JwtHelper->validateAccessToken($token);

        if (empty($payload) || !isset($payload['sub'])) {
            throw new \JsonRPC\Exception\AuthenticationFailureException('Invalid or expired access token');
        }

        // Load user
        $user = $this->userModel->getById($payload['sub']);

        if (empty($user) || $user['is_active'] != 1) {
            throw new \JsonRPC\Exception\AuthenticationFailureException('User not found or inactive');
        }

        return array(
            'valid' => true,
            'user' => array(
                'id' => $user['id'],
                'username' => $user['username'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ),
            'expires_at' => $payload['exp'],
            'issued_at' => $payload['iat'],
        );
    }
}
