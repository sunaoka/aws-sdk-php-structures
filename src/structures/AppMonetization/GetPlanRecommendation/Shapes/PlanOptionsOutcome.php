<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'HONORED'|'NOT_HONORED'|'NOT_REQUESTED' $preferenceOutcome
 * @property FreeTierOutcome|null $freeTier
 * @property MaxTierOutcome|null $maxTier
 * @property list<EvaluatedPlanPrice> $evaluatedPlanPrices
 */
class PlanOptionsOutcome extends Shape
{
    /**
     * @param array{
     *     preferenceOutcome: 'HONORED'|'NOT_HONORED'|'NOT_REQUESTED',
     *     freeTier?: FreeTierOutcome|null,
     *     maxTier?: MaxTierOutcome|null,
     *     evaluatedPlanPrices: list<EvaluatedPlanPrice>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
