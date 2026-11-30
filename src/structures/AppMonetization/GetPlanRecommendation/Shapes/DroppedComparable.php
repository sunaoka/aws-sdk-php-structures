<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property Price $price
 * @property string $reason
 */
class DroppedComparable extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     price: Price,
     *     reason: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
