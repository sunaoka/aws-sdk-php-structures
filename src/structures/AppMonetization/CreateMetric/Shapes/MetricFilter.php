<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateMetric\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $field
 * @property 'EQUALS'|'NOT_EQUALS'|'IN'|'NOT_IN' $operator
 * @property list<string> $values
 */
class MetricFilter extends Shape
{
    /**
     * @param array{
     *     field: string,
     *     operator: 'EQUALS'|'NOT_EQUALS'|'IN'|'NOT_IN',
     *     values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
