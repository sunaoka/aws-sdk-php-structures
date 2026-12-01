<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\AuthorizePaymentIntent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $value
 * @property 'USD'|'EUR' $currency
 */
class PaymentIntentAmount extends Shape
{
    /**
     * @param array{
     *     value: string,
     *     currency: 'USD'|'EUR'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
