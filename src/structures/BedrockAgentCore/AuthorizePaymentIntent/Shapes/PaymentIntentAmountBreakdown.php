<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\AuthorizePaymentIntent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PaymentIntentAmount|null $shipping
 * @property PaymentIntentAmount|null $tax
 * @property PaymentIntentAmount|null $discount
 */
class PaymentIntentAmountBreakdown extends Shape
{
    /**
     * @param array{
     *     shipping?: PaymentIntentAmount|null,
     *     tax?: PaymentIntentAmount|null,
     *     discount?: PaymentIntentAmount|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
