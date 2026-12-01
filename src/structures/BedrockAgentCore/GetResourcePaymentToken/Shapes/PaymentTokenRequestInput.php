<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\GetResourcePaymentToken\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CoinbaseCdpTokenRequestInput|null $coinbaseCdpTokenRequest
 * @property StripePrivyTokenRequestInput|null $stripePrivyTokenRequest
 * @property StripeTokenRequestInput|null $stripeTokenRequest
 * @property PayPalTokenRequestInput|null $payPalTokenRequest
 */
class PaymentTokenRequestInput extends Shape
{
    /**
     * @param array{
     *     coinbaseCdpTokenRequest?: CoinbaseCdpTokenRequestInput|null,
     *     stripePrivyTokenRequest?: StripePrivyTokenRequestInput|null,
     *     stripeTokenRequest?: StripeTokenRequestInput|null,
     *     payPalTokenRequest?: PayPalTokenRequestInput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
