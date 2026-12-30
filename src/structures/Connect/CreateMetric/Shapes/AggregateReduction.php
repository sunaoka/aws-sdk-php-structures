<?php

namespace Sunaoka\Aws\Structures\Connect\CreateMetric\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<EventAggregate> $Aggregates
 */
class AggregateReduction extends Shape
{
    /**
     * @param array{Aggregates: list<EventAggregate>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
