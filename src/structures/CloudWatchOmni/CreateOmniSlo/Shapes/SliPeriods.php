<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $periodMinutes
 * @property AlertRuleQuery $query
 * @property SliPeriodCondition|null $good
 * @property SliPeriodCondition|null $bad
 */
class SliPeriods extends Shape
{
    /**
     * @param array{
     *     periodMinutes?: int|null,
     *     query: AlertRuleQuery,
     *     good?: SliPeriodCondition|null,
     *     bad?: SliPeriodCondition|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
