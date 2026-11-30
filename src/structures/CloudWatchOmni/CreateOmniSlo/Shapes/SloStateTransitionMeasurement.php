<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $attainment
 * @property double|null $errorBudgetConsumedRatio
 * @property SloErrorBudget|null $errorBudget
 */
class SloStateTransitionMeasurement extends Shape
{
    /**
     * @param array{
     *     attainment?: double|null,
     *     errorBudgetConsumedRatio?: double|null,
     *     errorBudget?: SloErrorBudget|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
