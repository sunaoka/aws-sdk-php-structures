<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property BreakEvenPoint $expected
 * @property BreakEvenPoint $low
 * @property BreakEvenPoint $high
 */
class BreakEvenRange extends Shape
{
    /**
     * @param array{
     *     expected: BreakEvenPoint,
     *     low: BreakEvenPoint,
     *     high: BreakEvenPoint
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
