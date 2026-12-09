<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetResilienceScore\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $score
 * @property 'GOOD'|'FAIR'|'NEEDS_ATTENTION'|null $band
 * @property list<ScoreSignal>|null $signals
 */
class ResilienceScore extends Shape
{
    /**
     * @param array{
     *     score?: double|null,
     *     band?: 'GOOD'|'FAIR'|'NEEDS_ATTENTION'|null,
     *     signals?: list<ScoreSignal>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
