<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdatePlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'GRADUATED'|'VOLUME' $semantics
 * @property list<TierBand> $tiers
 */
class TieredOverage extends Shape
{
    /**
     * @param array{
     *     semantics: 'GRADUATED'|'VOLUME',
     *     tiers: list<TierBand>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
