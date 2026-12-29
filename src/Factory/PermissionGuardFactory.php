<?php

declare(strict_types=1);

namespace Dot\Rbac\Guard\Factory;

use Dot\Authorization\AuthorizationInterface;
use Dot\Rbac\Guard\Guard\AbstractGuard;
use Dot\Rbac\Guard\Guard\GuardInterface;
use Dot\Rbac\Guard\Options\RbacGuardOptions;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

use function in_array;
use function is_array;
use function is_string;

class PermissionGuardFactory
{
    /**
     * @param array<array-key, mixed>|null $options
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container, string $requestedName, ?array $options = null): mixed
    {
        $options              = $options ?? [];
        $authorizationService = $options[AbstractGuard::OPTION_AUTHORIZATION_SERVICE] ?? null;

        $options[AbstractGuard::OPTION_AUTHORIZATION_SERVICE] = is_string($authorizationService)
        && $container->has($authorizationService)
            ? $container->get($authorizationService)
            : $container->get(AuthorizationInterface::class);

        /** @var RbacGuardOptions $moduleOptions */
        $moduleOptions    = $container->get(RbacGuardOptions::class);
        $protectionPolicy = $options[AbstractGuard::OPTION_PROTECTION_POLICY] ?? null;

        $options[AbstractGuard::OPTION_PROTECTION_POLICY] = in_array(
            $protectionPolicy,
            [GuardInterface::POLICY_ALLOW, GuardInterface::POLICY_DENY],
            true
        ) ? $protectionPolicy : $moduleOptions->getProtectionPolicy();

        $rules = $options[AbstractGuard::OPTION_RULES] ?? null;

        $options[AbstractGuard::OPTION_RULES] = is_array($rules) ? $rules : [];

        return new $requestedName($options);
    }
}
