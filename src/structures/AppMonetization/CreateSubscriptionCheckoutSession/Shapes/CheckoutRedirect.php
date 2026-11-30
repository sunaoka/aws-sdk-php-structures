<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateSubscriptionCheckoutSession\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $checkoutUrl
 * @property \Aws\Api\DateTimeResult $expiresAt
 */
class CheckoutRedirect extends Shape
{
    /**
     * @param array{
     *     checkoutUrl: string,
     *     expiresAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
