<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Id
 * @property AnalyticsTimeRangeSegment|null $TimeRange
 * @property AnalyticsFilterSearchCriteria|null $Filters
 */
class AnalyticsDataSegment extends Shape
{
    /**
     * @param array{
     *     Id?: string|null,
     *     TimeRange?: AnalyticsTimeRangeSegment|null,
     *     Filters?: AnalyticsFilterSearchCriteria|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
