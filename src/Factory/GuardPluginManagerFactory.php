<?php

declare(strict_types=1);

namespace Dot\Rbac\Guard\Factory;

use Dot\Rbac\Guard\ConfigProvider;
use Dot\Rbac\Guard\Guard\GuardPluginManager;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

use function is_array;

class GuardPluginManagerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): GuardPluginManager
    {
        $config = $container->get('config')[ConfigProvider::CONFIG_KEY][ConfigProvider::CONFIG_GUARD_MANAGER] ?? [];

        return new GuardPluginManager($container, is_array($config) ? $config : []);
    }
}
