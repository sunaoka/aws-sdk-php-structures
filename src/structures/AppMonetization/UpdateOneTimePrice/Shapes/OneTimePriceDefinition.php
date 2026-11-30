<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateOneTimePrice\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property Price $price
 * @property string $metricId
 * @property int<0, max> $capacity
 */
class OneTimePriceDefinition extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     price: Price,
     *     metricId: string,
     *     capacity: int<0, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
