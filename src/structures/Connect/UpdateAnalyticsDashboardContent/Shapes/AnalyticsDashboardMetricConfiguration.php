<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<AnalyticsDataSegment>|null $DataSegments
 * @property list<AnalyticsWidgetGrouping>|null $Groupings
 * @property list<AnalyticsWidgetMetric>|null $Metrics
 * @property AnalyticsWidgetSortOrder|null $SortOrder
 * @property AnalyticsFilterSearchCriteria|null $Filters
 * @property string|null $DefaultResourceType
 * @property AnalyticsMetricConfigurationOverrides|null $Overrides
 */
class AnalyticsDashboardMetricConfiguration extends Shape
{
    /**
     * @param array{
     *     DataSegments?: list<AnalyticsDataSegment>|null,
     *     Groupings?: list<AnalyticsWidgetGrouping>|null,
     *     Metrics?: list<AnalyticsWidgetMetric>|null,
     *     SortOrder?: AnalyticsWidgetSortOrder|null,
     *     Filters?: AnalyticsFilterSearchCriteria|null,
     *     DefaultResourceType?: string|null,
     *     Overrides?: AnalyticsMetricConfigurationOverrides|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
