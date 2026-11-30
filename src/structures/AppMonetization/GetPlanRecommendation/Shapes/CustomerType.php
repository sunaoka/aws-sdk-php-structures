<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property double $share
 * @property double $usageMultiplier
 * @property double $valuePerUseMultiplier
 * @property 'SIMILAR'|'NORMAL'|'VARIED'|'EXTREME'|null $usageSpread
 * @property array<string, double>|null $featureWeights
 */
class CustomerType extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     share: double,
     *     usageMultiplier: double,
     *     valuePerUseMultiplier: double,
     *     usageSpread?: 'SIMILAR'|'NORMAL'|'VARIED'|'EXTREME'|null,
     *     featureWeights?: array<string, double>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
