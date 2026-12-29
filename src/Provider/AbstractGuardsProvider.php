<?php

declare(strict_types=1);

namespace Dot\Rbac\Guard\Provider;

use Dot\Rbac\Guard\Exception\RuntimeException;
use Dot\Rbac\Guard\Guard\Factory;

abstract class AbstractGuardsProvider implements GuardsProviderInterface
{
    /** Guards provider option: the guard factory. */
    public const string OPTION_GUARD_FACTORY = 'guard_factory';

    protected Factory $guardFactory;

    /**
     * @param array<array-key, mixed> $options
     */
    public function __construct(array $options = [])
    {
        if (isset($options[self::OPTION_GUARD_FACTORY]) && $options[self::OPTION_GUARD_FACTORY] instanceof Factory) {
            $this->setGuardFactory($options[self::OPTION_GUARD_FACTORY]);
        }

        if (! isset($this->guardFactory)) {
            throw new RuntimeException('Guard factory is required and was not set');
        }
    }

    public function getGuardFactory(): Factory
    {
        return $this->guardFactory;
    }

    public function setGuardFactory(Factory $guardFactory): void
    {
        $this->guardFactory = $guardFactory;
    }
}
