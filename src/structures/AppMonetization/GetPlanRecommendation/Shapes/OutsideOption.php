<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property double $monthlyCost
 * @property double|null $quality
 * @property array<string, double>|null $features
 */
class OutsideOption extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     monthlyCost: double,
     *     quality?: double|null,
     *     features?: array<string, double>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
