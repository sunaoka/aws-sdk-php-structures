<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double $margin
 * @property Price $price
 */
class CostCover extends Shape
{
    /**
     * @param array{
     *     margin: double,
     *     price: Price
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
