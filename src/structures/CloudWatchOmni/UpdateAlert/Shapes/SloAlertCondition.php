<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateAlert\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SloBurnRateCondition|null $burnRate
 * @property SloErrorBudgetCondition|null $errorBudget
 */
class SloAlertCondition extends Shape
{
    /**
     * @param array{
     *     burnRate?: SloBurnRateCondition|null,
     *     errorBudget?: SloErrorBudgetCondition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
