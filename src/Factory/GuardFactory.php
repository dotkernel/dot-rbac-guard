<?php

declare(strict_types=1);

namespace Dot\Rbac\Guard\Factory;

use Dot\Rbac\Guard\Guard\AbstractGuard;
use Dot\Rbac\Guard\Guard\GuardInterface;
use Dot\Rbac\Guard\Options\RbacGuardOptions;
use Dot\Rbac\Role\RoleServiceInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

use function in_array;
use function is_array;
use function is_string;

class GuardFactory
{
    /**
     * @param array<array-key, mixed>|null $options
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container, string $requestedName, ?array $options = null): mixed
    {
        $options     = $options ?? [];
        $roleService = $options[AbstractGuard::OPTION_ROLE_SERVICE] ?? null;

        $options[AbstractGuard::OPTION_ROLE_SERVICE] = is_string($roleService) && $container->has($roleService)
            ? $container->get($roleService)
            : $container->get(RoleServiceInterface::class);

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
