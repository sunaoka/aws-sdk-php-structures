<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsWidgetContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<AnalyticsWidgetMetric> $Metrics
 * @property list<AnalyticsDataSegment>|null $DataSegments
 * @property list<AnalyticsWidgetGrouping>|null $Groupings
 * @property AnalyticsWidgetSortOrder|null $SortOrder
 * @property AnalyticsFilterSearchCriteria|null $Filters
 * @property string|null $DefaultResourceType
 */
class AnalyticsWidgetMetricConfiguration extends Shape
{
    /**
     * @param array{
     *     Metrics: list<AnalyticsWidgetMetric>,
     *     DataSegments?: list<AnalyticsDataSegment>|null,
     *     Groupings?: list<AnalyticsWidgetGrouping>|null,
     *     SortOrder?: AnalyticsWidgetSortOrder|null,
     *     Filters?: AnalyticsFilterSearchCriteria|null,
     *     DefaultResourceType?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
