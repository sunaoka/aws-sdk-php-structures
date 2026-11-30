<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Price $low
 * @property Price $high
 */
class PriceRange extends Shape
{
    /**
     * @param array{
     *     low: Price,
     *     high: Price
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
