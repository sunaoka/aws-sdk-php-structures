<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'INCLUDED'|'INCLUDED_AS_REQUESTED'|'NOT_INCLUDED' $status
 * @property Price|null $price
 */
class MaxTierOutcome extends Shape
{
    /**
     * @param array{
     *     status: 'INCLUDED'|'INCLUDED_AS_REQUESTED'|'NOT_INCLUDED',
     *     price?: Price|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
