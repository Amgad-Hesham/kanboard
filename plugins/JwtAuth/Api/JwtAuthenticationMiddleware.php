<?php

namespace Kanboard\Plugin\JwtAuth\Api;

use JsonRPC\Exception\AccessDeniedException;
use JsonRPC\Exception\AuthenticationFailureException;
use JsonRPC\MiddlewareInterface;
use Kanboard\Api\Middleware\AuthenticationMiddleware;
use Kanboard\Core\Base;

/**
 * JWT Authentication Middleware Wrapper
 *
 * Wraps the standard AuthenticationMiddleware to bypass authentication
 * for JWT-specific endpoints (jwt.login, jwt.refresh, jwt.logout)
 *
 * @package Kanboard\Plugin\JwtAuth\Api
 */
class JwtAuthenticationMiddleware extends Base implements MiddlewareInterface
{
    /**
     * List of procedures that don't require authentication
     * @var array
     */
    private $publicProcedures = [
        'jwt.login',
        'jwt.refresh',
        'jwt.logout',
    ];

    /**
     * Execute Middleware
     *
     * @access public
     * @param  string $username
     * @param  string $password
     * @param  string $procedureName
     * @throws AccessDeniedException
     * @throws AuthenticationFailureException
     */
    public function execute($username, $password, $procedureName)
    {
        // Always dispatch bootstrap and set API scope
        $this->dispatcher->dispatch(new \Symfony\Contracts\EventDispatcher\Event, 'app.bootstrap');
        session_set('scope', 'API');

        // Skip authentication for public JWT endpoints
        if (in_array($procedureName, $this->publicProcedures)) {
            return;
        }

        // Check if JWT authentication succeeded during bootstrap
        if ($this->userSession->isLogged()) {
            return;
        }

        // Try pre-authentication (JWT and other providers)
        if ($this->authenticationManager->preAuthentication()) {
            return;
        }

        // For all other procedures, use the standard authentication middleware
        $authMiddleware = new AuthenticationMiddleware($this->container);
        $authMiddleware->execute($username, $password, $procedureName);
    }
}
