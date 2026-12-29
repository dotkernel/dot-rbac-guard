<?php

declare(strict_types=1);

namespace Dot\Rbac\Guard\Factory;

use Dot\Rbac\Guard\ConfigProvider;
use Dot\Rbac\Guard\Provider\GuardsProviderPluginManager;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

use function is_array;

class GuardsProviderPluginManagerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): GuardsProviderPluginManager
    {
        $config = $container->get('config')[ConfigProvider::CONFIG_KEY]
            [ConfigProvider::CONFIG_GUARDS_PROVIDER_MANAGER] ?? [];

        return new GuardsProviderPluginManager($container, is_array($config) ? $config : []);
    }
}
