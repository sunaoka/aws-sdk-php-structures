<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $planCode
 * @property string $name
 * @property 'MONTHLY'|'ANNUAL'|'ONE_TIME' $billingCycle
 * @property Price $price
 * @property list<RecommendedQuota> $includedQuotas
 * @property list<string> $upgradePlanCodes
 * @property list<string> $downgradePlanCodes
 */
class RecommendedPlan extends Shape
{
    /**
     * @param array{
     *     planCode: string,
     *     name: string,
     *     billingCycle: 'MONTHLY'|'ANNUAL'|'ONE_TIME',
     *     price: Price,
     *     includedQuotas: list<RecommendedQuota>,
     *     upgradePlanCodes: list<string>,
     *     downgradePlanCodes: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
