<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'LESSER'|'LESSER_OR_EQUAL'|'GREATER' $Comparison
 * @property double $ThresholdValue
 * @property 'SECONDS'|'MINUTES'|'HOURS'|'DAYS'|null $Unit
 */
class MetricThreshold extends Shape
{
    /**
     * @param array{
     *     Comparison: 'LESSER'|'LESSER_OR_EQUAL'|'GREATER',
     *     ThresholdValue: double,
     *     Unit?: 'SECONDS'|'MINUTES'|'HOURS'|'DAYS'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
