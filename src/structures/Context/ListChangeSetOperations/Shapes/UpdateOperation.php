<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSetOperations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Entity $entity
 * @property array<string, AnyValue> $properties
 */
class UpdateOperation extends Shape
{
    /**
     * @param array{
     *     entity: Entity,
     *     properties: array<string, AnyValue>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
