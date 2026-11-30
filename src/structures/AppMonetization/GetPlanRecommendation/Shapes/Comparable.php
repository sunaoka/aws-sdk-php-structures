<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $name
 * @property string $url
 * @property 'PAID_SUB'|'PER_REQUEST'|'FREE_CAPPED'|'FREEMIUM'|'ONE_TIME' $mechanism
 * @property Price $price
 * @property double|null $cap
 * @property double|null $includedUnits
 * @property double|null $overageRate
 * @property double|null $quality
 * @property array<string, double>|null $features
 */
class Comparable extends Shape
{
    /**
     * @param array{
     *     name?: string|null,
     *     url: string,
     *     mechanism: 'PAID_SUB'|'PER_REQUEST'|'FREE_CAPPED'|'FREEMIUM'|'ONE_TIME',
     *     price: Price,
     *     cap?: double|null,
     *     includedUnits?: double|null,
     *     overageRate?: double|null,
     *     quality?: double|null,
     *     features?: array<string, double>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
