<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateSubscriptionCheckoutSession\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CheckoutRedirect|null $paymentRequired
 * @property SubscriptionChange|null $paymentNotRequired
 * @property PlanSelectionRedirect|null $planSelectionRequired
 */
class CheckoutOutcome extends Shape
{
    /**
     * @param array{
     *     paymentRequired?: CheckoutRedirect|null,
     *     paymentNotRequired?: SubscriptionChange|null,
     *     planSelectionRequired?: PlanSelectionRedirect|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
