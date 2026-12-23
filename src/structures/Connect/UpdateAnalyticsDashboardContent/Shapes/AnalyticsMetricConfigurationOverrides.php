<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AnalyticsWidgetSortOrder|null $SortOrder
 * @property AnalyticsFilterSearchCriteria|null $Filters
 */
class AnalyticsMetricConfigurationOverrides extends Shape
{
    /**
     * @param array{
     *     SortOrder?: AnalyticsWidgetSortOrder|null,
     *     Filters?: AnalyticsFilterSearchCriteria|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
