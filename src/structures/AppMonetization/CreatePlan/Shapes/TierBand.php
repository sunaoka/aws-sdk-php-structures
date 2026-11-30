<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreatePlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, max> $firstUnit
 * @property int<1, max>|null $lastUnit
 * @property Price $unitPrice
 */
class TierBand extends Shape
{
    /**
     * @param array{
     *     firstUnit: int<1, max>,
     *     lastUnit?: int<1, max>|null,
     *     unitPrice: Price
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
