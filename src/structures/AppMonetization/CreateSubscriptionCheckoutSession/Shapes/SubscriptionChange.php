<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateSubscriptionCheckoutSession\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult $effectiveAt
 */
class SubscriptionChange extends Shape
{
    /**
     * @param array{effectiveAt: \Aws\Api\DateTimeResult} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
