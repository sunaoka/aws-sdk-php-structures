<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateMetricContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SingleEventSelection|null $SingleEventSelection
 * @property AggregateReduction|null $AggregateReduction
 */
class RelationshipCardinalityReduction extends Shape
{
    /**
     * @param array{
     *     SingleEventSelection?: SingleEventSelection|null,
     *     AggregateReduction?: AggregateReduction|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
