<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<ModelComparison> $modelComparison
 * @property list<'CLOSE_CALL'|'CHECKOUT_DROP_OFF'> $pricingModelCaveats
 * @property 'FLAT'|'TIERED'|'PER_USE'|'PER_USE_SPLIT'|null $frictionAlternative
 */
class PricingAnalysis extends Shape
{
    /**
     * @param array{
     *     modelComparison: list<ModelComparison>,
     *     pricingModelCaveats: list<'CLOSE_CALL'|'CHECKOUT_DROP_OFF'>,
     *     frictionAlternative?: 'FLAT'|'TIERED'|'PER_USE'|'PER_USE_SPLIT'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
