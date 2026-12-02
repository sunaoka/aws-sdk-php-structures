<?php

namespace Sunaoka\Aws\Structures\Context\TraverseAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property EdgeIdentifier $edgeId
 * @property array<string, AnyValue>|null $properties
 */
class PathEdge extends Shape
{
    /**
     * @param array{
     *     edgeId: EdgeIdentifier,
     *     properties?: array<string, AnyValue>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
