<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AnalyticsMetricDefinition $MetricDefinition
 * @property string|null $DisplayProperties
 * @property AnalyticsWidgetMetricOverrides|null $Overrides
 * @property string|null $Visibility
 */
class AnalyticsWidgetMetric extends Shape
{
    /**
     * @param array{
     *     MetricDefinition: AnalyticsMetricDefinition,
     *     DisplayProperties?: string|null,
     *     Overrides?: AnalyticsWidgetMetricOverrides|null,
     *     Visibility?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
