<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property string $actionName
 * @property int<0, max> $quantity
 * @property Price $price
 */
class RecommendedCreditPack extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     actionName: string,
     *     quantity: int<0, max>,
     *     price: Price
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
