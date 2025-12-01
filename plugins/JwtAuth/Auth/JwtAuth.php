<?php

namespace Kanboard\Plugin\JwtAuth\Auth;

use Kanboard\Core\Base;
use Kanboard\Core\Security\PreAuthenticationProviderInterface;
use Kanboard\User\DatabaseUserProvider;
use Kanboard\Model\UserModel;

/**
 * JWT Authentication Provider
 *
 * Implements PreAuthenticationProviderInterface to check JWT tokens
 * on every request before the standard authentication flow.
 *
 * @package Kanboard\Plugin\JwtAuth\Auth
 */
class JwtAuth extends Base implements PreAuthenticationProviderInterface
{
    /**
     * User information from validated JWT
     *
     * @var array
     */
    protected $userInfo = array();

    /**
     * Get authentication provider name
     *
     * @return string
     */
    public function getName()
    {
        return 'JWT';
    }

    /**
     * Authenticate user from JWT token
     *
     * @return bool
     */
    public function authenticate()
    {
        // Extract token from Authorization header
        $token = $this->getTokenFromRequest();

        if (empty($token)) {
            return false;
        }

        // Validate and decode token
        $payload = $this->helper->JwtHelper->validateAccessToken($token);

        if (empty($payload) || !isset($payload['sub'])) {
            return false;
        }

        // Load user from database
        $user = $this->userModel->getById($payload['sub']);

        if (empty($user) || $user['is_active'] != 1) {
            return false;
        }

        // Verify username matches (additional security check)
        if (isset($payload['username']) && $payload['username'] !== $user['username']) {
            return false;
        }

        // Store user info for getUser() method
        $this->userInfo = $user;

        // Mark session as API scope
        session_set('scope', 'API');

        return true;
    }

    /**
     * Get user object
     *
     * @return DatabaseUserProvider|null
     */
    public function getUser()
    {
        if (empty($this->userInfo)) {
            return null;
        }

        return new DatabaseUserProvider($this->userInfo);
    }

    /**
     * Extract JWT token from request
     * Checks Authorization header and falls back to query parameter
     *
     * @return string|null
     */
    private function getTokenFromRequest()
    {
        // Check Authorization header
        $authHeader = $this->request->getHeader('Authorization');

        if (!empty($authHeader)) {
            $token = $this->helper->JwtHelper->extractTokenFromHeader($authHeader);
            
            if (!empty($token)) {
                return $token;
            }
        }

        // Alternative: Check for token in HTTP_AUTHORIZATION server variable
        // (Some servers don't pass Authorization header properly)
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $token = $this->helper->JwtHelper->extractTokenFromHeader($_SERVER['HTTP_AUTHORIZATION']);
            
            if (!empty($token)) {
                return $token;
            }
        }

        // Alternative: Check for token in query parameter (less secure, but sometimes needed)
        // Only use this as last resort for specific use cases
        if (defined('JWT_ALLOW_QUERY_PARAM') && JWT_ALLOW_QUERY_PARAM === true) {
            $token = $this->request->getStringParam('token');
            
            if (!empty($token)) {
                return $token;
            }
        }

        return null;
    }
}
