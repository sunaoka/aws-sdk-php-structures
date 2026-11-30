<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'OPTED_IN'|'OPTED_OUT'|null $comparablesOptIn
 * @property list<Comparable>|null $comparables
 * @property list<OutsideOption>|null $outsideOptions
 */
class AlternativeInputs extends Shape
{
    /**
     * @param array{
     *     comparablesOptIn?: 'OPTED_IN'|'OPTED_OUT'|null,
     *     comparables?: list<Comparable>|null,
     *     outsideOptions?: list<OutsideOption>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
