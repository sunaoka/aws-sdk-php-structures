<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'COMPLETE'|'INCOMPLETE'|'NOT_CHECKED' $status
 * @property 'MODELED'|'COVERED'|'ARITHMETIC'|'NOT_CHECKED' $coverStatus
 * @property list<CostCover> $coverPrices
 * @property BreakEvenRange|null $breakEven
 * @property double|null $impliedMargin
 */
class CostOutcome extends Shape
{
    /**
     * @param array{
     *     status: 'COMPLETE'|'INCOMPLETE'|'NOT_CHECKED',
     *     coverStatus: 'MODELED'|'COVERED'|'ARITHMETIC'|'NOT_CHECKED',
     *     coverPrices: list<CostCover>,
     *     breakEven?: BreakEvenRange|null,
     *     impliedMargin?: double|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
