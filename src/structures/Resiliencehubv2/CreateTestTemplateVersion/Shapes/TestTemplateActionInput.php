<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\CreateTestTemplateVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $actionName
 * @property string $actionId
 * @property array<string, string>|null $parameters
 * @property list<string>|null $startAfter
 */
class TestTemplateActionInput extends Shape
{
    /**
     * @param array{
     *     actionName: string,
     *     actionId: string,
     *     parameters?: array<string, string>|null,
     *     startAfter?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
