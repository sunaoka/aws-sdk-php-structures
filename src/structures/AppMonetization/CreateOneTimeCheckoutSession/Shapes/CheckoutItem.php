<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateOneTimeCheckoutSession\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $oneTimePriceId
 * @property int<1, 40>|null $quantity
 */
class CheckoutItem extends Shape
{
    /**
     * @param array{
     *     oneTimePriceId: string,
     *     quantity?: int<1, 40>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
