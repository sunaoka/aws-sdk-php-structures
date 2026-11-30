<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, 10000000000>|null $expectedUsers
 * @property MeasuredConversion|null $measuredConversion
 * @property list<CustomerType>|null $customerTypes
 * @property CheckoutDropOff|null $checkoutDropOff
 */
class MarketInputs extends Shape
{
    /**
     * @param array{
     *     expectedUsers?: int<1, 10000000000>|null,
     *     measuredConversion?: MeasuredConversion|null,
     *     customerTypes?: list<CustomerType>|null,
     *     checkoutDropOff?: CheckoutDropOff|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
