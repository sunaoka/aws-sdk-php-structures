<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\PutScoringConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property TestRunSuccessRateSignal|null $testRunSuccessRate
 */
class ResilienceTestingSignals extends Shape
{
    /**
     * @param array{testRunSuccessRate?: TestRunSuccessRateSignal|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
