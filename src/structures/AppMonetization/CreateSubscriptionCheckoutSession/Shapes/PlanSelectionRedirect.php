<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateSubscriptionCheckoutSession\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $pricingUrl
 * @property string|null $sessionToken
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 */
class PlanSelectionRedirect extends Shape
{
    /**
     * @param array{
     *     pricingUrl: string,
     *     sessionToken?: string|null,
     *     expiresAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
