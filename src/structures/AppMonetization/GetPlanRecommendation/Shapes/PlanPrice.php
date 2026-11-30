<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $planCode
 * @property string|null $actionName
 * @property Price $price
 */
class PlanPrice extends Shape
{
    /**
     * @param array{
     *     planCode: string,
     *     actionName?: string|null,
     *     price: Price
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
