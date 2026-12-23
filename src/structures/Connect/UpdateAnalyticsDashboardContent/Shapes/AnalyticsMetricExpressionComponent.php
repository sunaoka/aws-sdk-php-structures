<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $MetricId
 * @property string|null $SegmentId
 * @property string|null $Alias
 * @property list<MetricThreshold>|null $Thresholds
 * @property list<MetricFilterV2>|null $MetricFilters
 * @property bool|null $DropLastGrouping
 */
class AnalyticsMetricExpressionComponent extends Shape
{
    /**
     * @param array{
     *     MetricId?: string|null,
     *     SegmentId?: string|null,
     *     Alias?: string|null,
     *     Thresholds?: list<MetricThreshold>|null,
     *     MetricFilters?: list<MetricFilterV2>|null,
     *     DropLastGrouping?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
