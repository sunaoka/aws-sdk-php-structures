<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreatePlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max> $includedQuantity
 * @property 'NO_OVERAGE_THROTTLE'|'APPLY_FIXED_OVERAGE'|'APPLY_TIERED_OVERAGE'|null $overagePolicy
 * @property Price|null $overagePrice
 * @property TieredOverage|null $tieredOverage
 * @property int<0, max>|null $maxQuantity
 */
class AppQuota extends Shape
{
    /**
     * @param array{
     *     includedQuantity: int<0, max>,
     *     overagePolicy?: 'NO_OVERAGE_THROTTLE'|'APPLY_FIXED_OVERAGE'|'APPLY_TIERED_OVERAGE'|null,
     *     overagePrice?: Price|null,
     *     tieredOverage?: TieredOverage|null,
     *     maxQuantity?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
