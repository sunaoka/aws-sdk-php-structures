<?php

namespace Sunaoka\Aws\Structures\Context\TraverseAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $edgeTypes
 * @property 'OUTGOING'|'INCOMING'|'BOTH' $direction
 * @property int<1, 3> $maxDepth
 */
class TraversalStrategy extends Shape
{
    /**
     * @param array{
     *     edgeTypes?: list<string>|null,
     *     direction: 'OUTGOING'|'INCOMING'|'BOTH',
     *     maxDepth: int<1, 3>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
