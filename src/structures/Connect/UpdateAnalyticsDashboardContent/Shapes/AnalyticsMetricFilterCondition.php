<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $MetricAlias
 * @property 'LESSER'|'LESSER_OR_EQUAL'|'GREATER'|'GREATER_OR_EQUAL'|'EQUAL'|'NOT_APPLICABLE' $Comparison
 * @property list<double>|null $Values
 */
class AnalyticsMetricFilterCondition extends Shape
{
    /**
     * @param array{
     *     MetricAlias: string,
     *     Comparison: 'LESSER'|'LESSER_OR_EQUAL'|'GREATER'|'GREATER_OR_EQUAL'|'EQUAL'|'NOT_APPLICABLE',
     *     Values?: list<double>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
