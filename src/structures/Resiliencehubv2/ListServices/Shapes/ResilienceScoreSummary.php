<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListServices\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $score
 * @property 'GOOD'|'FAIR'|'NEEDS_ATTENTION'|null $band
 */
class ResilienceScoreSummary extends Shape
{
    /**
     * @param array{
     *     score?: double|null,
     *     band?: 'GOOD'|'FAIR'|'NEEDS_ATTENTION'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
