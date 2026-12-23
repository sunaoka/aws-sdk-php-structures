<?php

namespace Sunaoka\Aws\Structures\Connect\SearchAnalyticsDashboards\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<AnalyticsDashboardSearchCriteria>|null $OrConditions
 * @property list<AnalyticsDashboardSearchCriteria>|null $AndConditions
 * @property StringCondition|null $StringCondition
 * @property DateTimeCondition|null $DateTimeCondition
 */
class AnalyticsDashboardSearchCriteria extends Shape
{
    /**
     * @param array{
     *     OrConditions?: list<AnalyticsDashboardSearchCriteria>|null,
     *     AndConditions?: list<AnalyticsDashboardSearchCriteria>|null,
     *     StringCondition?: StringCondition|null,
     *     DateTimeCondition?: DateTimeCondition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
