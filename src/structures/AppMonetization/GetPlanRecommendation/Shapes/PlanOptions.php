<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'FLAT'|'TIERED'|'PER_USE'|'PER_USE_SPLIT'|null $pricingModelPreference
 * @property 'INCLUDE'|'EXCLUDE'|null $freeTierInclusion
 * @property 'INCLUDE'|'EXCLUDE'|null $maxTierInclusion
 * @property 'INCLUDE'|'EXCLUDE'|null $annualPlanInclusion
 * @property 'INCLUDE'|'EXCLUDE'|null $creditPackInclusion
 * @property list<PlanPrice>|null $planPrices
 * @property PublishedPrice|null $publishedPrice
 */
class PlanOptions extends Shape
{
    /**
     * @param array{
     *     pricingModelPreference?: 'FLAT'|'TIERED'|'PER_USE'|'PER_USE_SPLIT'|null,
     *     freeTierInclusion?: 'INCLUDE'|'EXCLUDE'|null,
     *     maxTierInclusion?: 'INCLUDE'|'EXCLUDE'|null,
     *     annualPlanInclusion?: 'INCLUDE'|'EXCLUDE'|null,
     *     creditPackInclusion?: 'INCLUDE'|'EXCLUDE'|null,
     *     planPrices?: list<PlanPrice>|null,
     *     publishedPrice?: PublishedPrice|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
