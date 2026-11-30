<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'SCORING_THROTTLED'|'SCORING_ERROR'|'EVALUATOR_ERROR'|'SPANS_MISSING' $code
 */
class ScoringError extends Shape
{
    /**
     * @param array{code: 'SCORING_THROTTLED'|'SCORING_ERROR'|'EVALUATOR_ERROR'|'SPANS_MISSING'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
