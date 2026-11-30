<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $planCode
 * @property Price $price
 * @property string $monthlyProfit
 * @property double $paidShare
 * @property 'HEALTHY'|'THIN_MARGIN'|'NOT_MONETIZABLE'|'COST_ONLY'|'COST_NOT_CHECKED' $verdict
 * @property list<RecommendedPlan>|null $plans
 * @property list<RecommendedCreditPack>|null $creditPacks
 */
class EvaluatedPlanPrice extends Shape
{
    /**
     * @param array{
     *     planCode: string,
     *     price: Price,
     *     monthlyProfit: string,
     *     paidShare: double,
     *     verdict: 'HEALTHY'|'THIN_MARGIN'|'NOT_MONETIZABLE'|'COST_ONLY'|'COST_NOT_CHECKED',
     *     plans?: list<RecommendedPlan>|null,
     *     creditPacks?: list<RecommendedCreditPack>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
