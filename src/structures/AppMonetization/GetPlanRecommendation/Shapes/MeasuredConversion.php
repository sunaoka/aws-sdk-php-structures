<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 10000000000> $payingUsers
 * @property int<1, 10000000000> $users
 */
class MeasuredConversion extends Shape
{
    /**
     * @param array{
     *     payingUsers: int<0, 10000000000>,
     *     users: int<1, 10000000000>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
