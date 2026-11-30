<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double $target
 * @property double|null $warningBudgetConsumedRatio
 * @property SloTimeWindow $timeWindow
 */
class SloObjective extends Shape
{
    /**
     * @param array{
     *     target: double,
     *     warningBudgetConsumedRatio?: double|null,
     *     timeWindow: SloTimeWindow
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
