<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdatePlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, max>|null $retryAttempts
 * @property int<0, max>|null $retryWindowDays
 * @property string|null $downgradeToPlanId
 */
class PaymentFailurePolicy extends Shape
{
    /**
     * @param array{
     *     retryAttempts?: int<1, max>|null,
     *     retryWindowDays?: int<0, max>|null,
     *     downgradeToPlanId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
