<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Price $costPerPayer
 * @property double $payers
 */
class BreakEvenPoint extends Shape
{
    /**
     * @param array{
     *     costPerPayer: Price,
     *     payers: double
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
