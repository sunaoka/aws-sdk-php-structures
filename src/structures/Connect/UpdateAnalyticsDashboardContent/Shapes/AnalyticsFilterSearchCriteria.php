<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<AnalyticsFilterSearchCriteria>|null $OrConditions
 * @property list<AnalyticsFilterSearchCriteria>|null $AndConditions
 * @property AnalyticsNumberFilterCondition|null $NumberCondition
 * @property AnalyticsStringFilterCondition|null $StringCondition
 * @property AnalyticsBooleanFilterCondition|null $BooleanCondition
 * @property AnalyticsMetricFilterCondition|null $MetricCondition
 * @property AnalyticsTagFilterCondition|null $TagCondition
 */
class AnalyticsFilterSearchCriteria extends Shape
{
    /**
     * @param array{
     *     OrConditions?: list<AnalyticsFilterSearchCriteria>|null,
     *     AndConditions?: list<AnalyticsFilterSearchCriteria>|null,
     *     NumberCondition?: AnalyticsNumberFilterCondition|null,
     *     StringCondition?: AnalyticsStringFilterCondition|null,
     *     BooleanCondition?: AnalyticsBooleanFilterCondition|null,
     *     MetricCondition?: AnalyticsMetricFilterCondition|null,
     *     TagCondition?: AnalyticsTagFilterCondition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
