<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateMetric\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<MetricFilter> $filters
 * @property 'SUM'|'COUNT'|'MAX' $function
 * @property string|null $functionField
 * @property list<string> $groupBy
 * @property 'MONTHLY' $period
 */
class MetricDefinition extends Shape
{
    /**
     * @param array{
     *     filters: list<MetricFilter>,
     *     function: 'SUM'|'COUNT'|'MAX',
     *     functionField?: string|null,
     *     groupBy: list<string>,
     *     period: 'MONTHLY'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
