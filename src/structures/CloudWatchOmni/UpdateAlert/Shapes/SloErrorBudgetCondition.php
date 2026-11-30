<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateAlert\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $warningThreshold
 * @property double|null $criticalThreshold
 */
class SloErrorBudgetCondition extends Shape
{
    /**
     * @param array{
     *     warningThreshold?: double|null,
     *     criticalThreshold?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
