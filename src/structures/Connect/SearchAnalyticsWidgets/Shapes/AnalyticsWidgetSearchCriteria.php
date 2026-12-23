<?php

namespace Sunaoka\Aws\Structures\Connect\SearchAnalyticsWidgets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<AnalyticsWidgetSearchCriteria>|null $OrConditions
 * @property list<AnalyticsWidgetSearchCriteria>|null $AndConditions
 * @property StringCondition|null $StringCondition
 * @property DateTimeCondition|null $DateTimeCondition
 */
class AnalyticsWidgetSearchCriteria extends Shape
{
    /**
     * @param array{
     *     OrConditions?: list<AnalyticsWidgetSearchCriteria>|null,
     *     AndConditions?: list<AnalyticsWidgetSearchCriteria>|null,
     *     StringCondition?: StringCondition|null,
     *     DateTimeCondition?: DateTimeCondition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
