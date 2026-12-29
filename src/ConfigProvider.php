<?php

declare(strict_types=1);

namespace Dot\Rbac\Guard;

use Dot\Rbac\Guard\Factory\ForbiddenHandlerFactory;
use Dot\Rbac\Guard\Factory\GuardPluginManagerFactory;
use Dot\Rbac\Guard\Factory\GuardsProviderPluginManagerFactory;
use Dot\Rbac\Guard\Factory\RbacGuardMiddlewareFactory;
use Dot\Rbac\Guard\Factory\RbacGuardOptionsFactory;
use Dot\Rbac\Guard\Guard\GuardInterface;
use Dot\Rbac\Guard\Guard\GuardPluginManager;
use Dot\Rbac\Guard\Middleware\ForbiddenHandler;
use Dot\Rbac\Guard\Middleware\RbacGuardMiddleware;
use Dot\Rbac\Guard\Options\RbacGuardOptions;
use Dot\Rbac\Guard\Provider\GuardsProviderPluginManager;

class ConfigProvider
{
    /** The configuration key of the package. */
    public const string CONFIG_KEY                     = 'dot_authorization';
    public const string CONFIG_PROTECTION_POLICY       = 'protection_policy';
    public const string CONFIG_GUARDS_PROVIDER_MANAGER = 'guards_provider_manager';
    public const string CONFIG_GUARD_MANAGER           = 'guard_manager';
    public const string CONFIG_GUARDS_PROVIDER         = 'guards_provider';
    public const string CONFIG_MESSAGES_OPTIONS        = 'messages_options';

    /**
     * @return array<string, mixed>
     */
    public function __invoke(): array
    {
        return [
            'dependencies'   => [
                'factories' => [
                    GuardPluginManager::class          => GuardPluginManagerFactory::class,
                    GuardsProviderPluginManager::class => GuardsProviderPluginManagerFactory::class,
                    RbacGuardOptions::class            => RbacGuardOptionsFactory::class,
                    RbacGuardMiddleware::class         => RbacGuardMiddlewareFactory::class,
                    ForbiddenHandler::class            => ForbiddenHandlerFactory::class,
                ],
            ],
            self::CONFIG_KEY => [
                self::CONFIG_PROTECTION_POLICY       => GuardInterface::POLICY_ALLOW,
                self::CONFIG_GUARDS_PROVIDER_MANAGER => [],
                self::CONFIG_GUARD_MANAGER           => [],
                self::CONFIG_GUARDS_PROVIDER         => [],
                self::CONFIG_MESSAGES_OPTIONS        => [],
            ],
        ];
    }
}
