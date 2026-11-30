<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property EvaluatorCriterion|null $evaluator
 */
class CaseCriterion extends Shape
{
    /**
     * @param array{evaluator?: EvaluatorCriterion|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
