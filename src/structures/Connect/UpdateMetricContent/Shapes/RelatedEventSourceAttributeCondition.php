<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateMetricContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property MetricFilterNumberCondition|null $NumberCondition
 * @property MetricFilterStringCondition|null $StringCondition
 * @property MetricFilterBooleanCondition|null $BooleanCondition
 */
class RelatedEventSourceAttributeCondition extends Shape
{
    /**
     * @param array{
     *     NumberCondition?: MetricFilterNumberCondition|null,
     *     StringCondition?: MetricFilterStringCondition|null,
     *     BooleanCondition?: MetricFilterBooleanCondition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
