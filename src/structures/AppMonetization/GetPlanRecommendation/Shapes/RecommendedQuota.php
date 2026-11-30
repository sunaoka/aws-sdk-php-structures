<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $actionName
 * @property int<0, max> $includedQuantity
 * @property 'NO_OVERAGE_THROTTLE'|'APPLY_FIXED_OVERAGE'|'APPLY_TIERED_OVERAGE' $overagePolicy
 * @property Price|null $overagePrice
 */
class RecommendedQuota extends Shape
{
    /**
     * @param array{
     *     actionName: string,
     *     includedQuantity: int<0, max>,
     *     overagePolicy: 'NO_OVERAGE_THROTTLE'|'APPLY_FIXED_OVERAGE'|'APPLY_TIERED_OVERAGE',
     *     overagePrice?: Price|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
