<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $name
 * @property string|null $unit
 * @property double|null $unitCost
 * @property double $typicalMonthlyUsage
 * @property double|null $minutesSaved
 * @property double|null $moneySaved
 * @property double|null $valuePerUse
 */
class BillableAction extends Shape
{
    /**
     * @param array{
     *     name?: string|null,
     *     unit?: string|null,
     *     unitCost?: double|null,
     *     typicalMonthlyUsage: double,
     *     minutesSaved?: double|null,
     *     moneySaved?: double|null,
     *     valuePerUse?: double|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
