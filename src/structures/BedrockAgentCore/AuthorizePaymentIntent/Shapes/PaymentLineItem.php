<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\AuthorizePaymentIntent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sku
 * @property int<1, max> $quantity
 * @property PaymentIntentAmount $amount
 */
class PaymentLineItem extends Shape
{
    /**
     * @param array{
     *     sku: string,
     *     quantity: int<1, max>,
     *     amount: PaymentIntentAmount
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
