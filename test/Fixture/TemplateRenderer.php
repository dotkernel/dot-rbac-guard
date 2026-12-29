<?php

declare(strict_types=1);

namespace DotTest\Rbac\Guard\Fixture;

use Mezzio\Template\TemplateRendererInterface;

use function is_array;
use function is_scalar;

/**
 * Renders "template: message" and records the last template data.
 */
final class TemplateRenderer implements TemplateRendererInterface
{
    public string $lastTemplate = '';

    /** @var array<array-key, mixed> */
    public array $lastParams = [];

    /**
     * @param non-empty-string $name
     * @param array<non-empty-string, mixed>|object $params
     */
    public function render(string $name, array|object $params = []): string
    {
        $this->lastTemplate = $name;
        $this->lastParams   = is_array($params) ? $params : [];
        $message            = $this->lastParams['message'] ?? '';

        return $name . ': ' . (is_scalar($message) ? (string) $message : '');
    }

    public function addDefaultParam(string $templateName, string $param, mixed $value): void
    {
    }
}
