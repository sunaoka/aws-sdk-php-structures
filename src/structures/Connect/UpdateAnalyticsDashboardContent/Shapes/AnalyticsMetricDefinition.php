<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $MetricId
 * @property string|null $MetricExpression
 * @property list<AnalyticsMetricExpressionComponent>|null $MetricExpressionComponents
 * @property string|null $SegmentId
 * @property string|null $Alias
 * @property list<MetricFilterV2>|null $MetricFilters
 * @property list<MetricThreshold>|null $Thresholds
 */
class AnalyticsMetricDefinition extends Shape
{
    /**
     * @param array{
     *     MetricId?: string|null,
     *     MetricExpression?: string|null,
     *     MetricExpressionComponents?: list<AnalyticsMetricExpressionComponent>|null,
     *     SegmentId?: string|null,
     *     Alias?: string|null,
     *     MetricFilters?: list<MetricFilterV2>|null,
     *     Thresholds?: list<MetricThreshold>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
