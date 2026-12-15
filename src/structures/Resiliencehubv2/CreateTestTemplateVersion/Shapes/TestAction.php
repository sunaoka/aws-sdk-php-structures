<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\CreateTestTemplateVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $actionId
 * @property string|null $description
 * @property string $resourceType
 * @property string|null $actionName
 * @property array<string, string>|null $parameters
 * @property list<string>|null $startAfter
 */
class TestAction extends Shape
{
    /**
     * @param array{
     *     actionId: string,
     *     description?: string|null,
     *     resourceType: string,
     *     actionName?: string|null,
     *     parameters?: array<string, string>|null,
     *     startAfter?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
