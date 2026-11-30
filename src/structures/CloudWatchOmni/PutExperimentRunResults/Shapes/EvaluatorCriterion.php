<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $evaluatorId
 * @property RuleThreshold $threshold
 */
class EvaluatorCriterion extends Shape
{
    /**
     * @param array{
     *     evaluatorId: string,
     *     threshold: RuleThreshold
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
