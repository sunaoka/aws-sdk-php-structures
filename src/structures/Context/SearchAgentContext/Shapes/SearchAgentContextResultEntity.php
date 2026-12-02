<?php

namespace Sunaoka\Aws\Structures\Context\SearchAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $nodeId
 * @property EdgeIdentifier|null $edgeId
 * @property 'NODE'|'EDGE' $entityType
 * @property string|null $summary
 * @property double $score
 * @property array<string, AnyValue>|null $properties
 */
class SearchAgentContextResultEntity extends Shape
{
    /**
     * @param array{
     *     nodeId?: string|null,
     *     edgeId?: EdgeIdentifier|null,
     *     entityType: 'NODE'|'EDGE',
     *     summary?: string|null,
     *     score: double,
     *     properties?: array<string, AnyValue>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
