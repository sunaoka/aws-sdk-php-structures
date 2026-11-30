<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $actionName
 * @property Price $price
 */
class UnitPrice extends Shape
{
    /**
     * @param array{
     *     actionName: string,
     *     price: Price
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
