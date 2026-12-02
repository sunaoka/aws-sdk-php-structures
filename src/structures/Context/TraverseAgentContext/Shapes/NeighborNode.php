<?php

namespace Sunaoka\Aws\Structures\Context\TraverseAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $nodeId
 * @property array<string, AnyValue>|null $properties
 * @property int $depth
 * @property list<PathEdge>|null $pathEdges
 */
class NeighborNode extends Shape
{
    /**
     * @param array{
     *     nodeId: string,
     *     properties?: array<string, AnyValue>|null,
     *     depth: int,
     *     pathEdges?: list<PathEdge>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
