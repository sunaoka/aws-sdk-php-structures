<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'FLAT'|'TIERED'|'PER_USE'|'PER_USE_SPLIT' $pricingModel
 * @property string $monthlyProfit
 * @property Price $monthlyRevenue
 * @property double|null $margin
 * @property double $paidShare
 */
class ModelComparison extends Shape
{
    /**
     * @param array{
     *     pricingModel: 'FLAT'|'TIERED'|'PER_USE'|'PER_USE_SPLIT',
     *     monthlyProfit: string,
     *     monthlyRevenue: Price,
     *     margin?: double|null,
     *     paidShare: double
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
