<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSetOperations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Entity|null $entity
 * @property array<string, AnyValue> $properties
 */
class PutOperation extends Shape
{
    /**
     * @param array{
     *     entity?: Entity|null,
     *     properties: array<string, AnyValue>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
