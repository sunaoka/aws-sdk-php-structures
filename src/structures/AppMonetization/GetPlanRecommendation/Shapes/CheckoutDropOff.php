<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $freePlan
 * @property double|null $flat
 * @property double|null $perUse
 * @property double|null $tiered
 */
class CheckoutDropOff extends Shape
{
    /**
     * @param array{
     *     freePlan?: double|null,
     *     flat?: double|null,
     *     perUse?: double|null,
     *     tiered?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
