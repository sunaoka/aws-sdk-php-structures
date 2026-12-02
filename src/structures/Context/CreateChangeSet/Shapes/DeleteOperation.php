<?php

namespace Sunaoka\Aws\Structures\Context\CreateChangeSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Entity $entity
 * @property array<string, AnyValue>|null $properties
 */
class DeleteOperation extends Shape
{
    /**
     * @param array{
     *     entity: Entity,
     *     properties?: array<string, AnyValue>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
