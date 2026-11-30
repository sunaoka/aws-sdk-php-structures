<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ACTUALS'|'LIVE'|'ESTIMATE'|'NONE'|null $source
 * @property list<string>|null $unknown
 * @property double|null $fixedMonthlyCost
 * @property list<double>|null $margins
 */
class CostInputs extends Shape
{
    /**
     * @param array{
     *     source?: 'ACTUALS'|'LIVE'|'ESTIMATE'|'NONE'|null,
     *     unknown?: list<string>|null,
     *     fixedMonthlyCost?: double|null,
     *     margins?: list<double>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
