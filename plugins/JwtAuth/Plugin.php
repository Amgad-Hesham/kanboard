<?php

namespace Kanboard\Plugin\JwtAuth;

use Kanboard\Core\Plugin\Base;
use Kanboard\Plugin\JwtAuth\Auth\JwtAuth;

/**
 * JWT Authentication Plugin
 *
 * Provides modern JWT-based authentication with access/refresh token pattern
 * for RESTful API access following OAuth 2.0 best practices.
 *
 * @package  Kanboard\Plugin\JwtAuth
 * @author   Kanboard Team
 */
class Plugin extends Base
{
    /**
     * Called when app.bootstrap event is triggered
     * This runs before API middleware is executed
     */
    public function onStartup()
    {
        // Override API middleware with JWT-aware version
        $api = $this->container['api'];
        $middlewareHandler = $api->getMiddlewareHandler();
        
        // Clear existing middlewares by reflection
        $reflection = new \ReflectionClass($middlewareHandler);
        $property = $reflection->getProperty('middleware');
        $property->setAccessible(true);
        $property->setValue($middlewareHandler, array());
        
        // Add JWT-aware middleware
        $middlewareHandler->withMiddleware(new \Kanboard\Plugin\JwtAuth\Api\JwtAuthenticationMiddleware($this->container));
    }

    /**
     * Initialize the plugin
     * Register authentication provider and API endpoints
     */
    public function initialize()
    {
        // Register JWT authentication provider
        $this->authenticationManager->register(new JwtAuth($this->container));

        // Register API procedures for token management
        $container = $this->container;
        
        // Login endpoint - generates access and refresh tokens
        $this->api->getProcedureHandler()->withCallback('jwt.login', function($username, $password) use ($container) {
            $procedure = new \Kanboard\Plugin\JwtAuth\Api\JwtProcedure($container);
            return $procedure->login($username, $password);
        });

        // Refresh token endpoint - generates new access token
        $this->api->getProcedureHandler()->withCallback('jwt.refresh', function($refreshToken) use ($container) {
            $procedure = new \Kanboard\Plugin\JwtAuth\Api\JwtProcedure($container);
            return $procedure->refresh($refreshToken);
        });

        // Logout endpoint - revokes refresh token
        $this->api->getProcedureHandler()->withCallback('jwt.logout', function($refreshToken) use ($container) {
            $procedure = new \Kanboard\Plugin\JwtAuth\Api\JwtProcedure($container);
            return $procedure->logout($refreshToken);
        });

        // Validate token endpoint - checks if access token is valid
        $this->api->getProcedureHandler()->withCallback('jwt.validate', function() use ($container) {
            $procedure = new \Kanboard\Plugin\JwtAuth\Api\JwtProcedure($container);
            return $procedure->validate();
        });
    }

    /**
     * Register plugin classes with dependency injection container
     *
     * @return array
     */
    public function getClasses()
    {
        return array(
            'Plugin\JwtAuth\Model' => array(
                'JwtTokenModel',
            ),
        );
    }

    /**
     * Register plugin helpers with dependency injection container
     *
     * @return array
     */
    public function getHelpers()
    {
        return array(
            'Plugin\JwtAuth\Helper' => array(
                'JwtHelper',
            ),
        );
    }

    /**
     * Get plugin name
     *
     * @return string
     */
    public function getPluginName()
    {
        return 'JWT Authentication';
    }

    /**
     * Get plugin description
     *
     * @return string
     */
    public function getPluginDescription()
    {
        return 'Modern JWT-based authentication with access/refresh token pattern for RESTful API access';
    }

    /**
     * Get plugin author
     *
     * @return string
     */
    public function getPluginAuthor()
    {
        return 'Kanboard Team';
    }

    /**
     * Get plugin version
     *
     * @return string
     */
    public function getPluginVersion()
    {
        return '1.0.0';
    }

    /**
     * Get plugin homepage
     *
     * @return string
     */
    public function getPluginHomepage()
    {
        return 'https://github.com/kanboard/plugin-jwt-auth';
    }

    /**
     * Get compatible version
     *
     * @return string
     */
    public function getCompatibleVersion()
    {
        return '>=1.0.37';
    }
}
