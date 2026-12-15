<?php

declare(strict_types=1);

namespace Dot\Rbac\Guard\Factory;

use Dot\Rbac\Guard\Guard\Factory;
use Dot\Rbac\Guard\Guard\GuardPluginManager;
use Dot\Rbac\Guard\Provider\AbstractGuardsProvider;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

use function is_string;

class GuardsProviderFactory
{
    /**
     * @param array<array-key, mixed>|null $options
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container, string $requestedName, ?array $options = null): mixed
    {
        $options      = $options ?? [];
        $guardFactory = $options[AbstractGuardsProvider::OPTION_GUARD_FACTORY] ?? null;

        $options[AbstractGuardsProvider::OPTION_GUARD_FACTORY] = is_string($guardFactory)
        && $container->has($guardFactory)
            ? $container->get($guardFactory)
            : new Factory($container, $container->get(GuardPluginManager::class));

        return new $requestedName($options);
    }
}
