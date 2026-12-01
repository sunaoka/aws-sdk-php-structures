<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateModelMonitorConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property EvalCriteriaConfig|null $EvalCriteria
 * @property list<EvalCriteriaConfig>|null $EvalCriteriaList
 */
class EvaluationConfig extends Shape
{
    /**
     * @param array{
     *     EvalCriteria?: EvalCriteriaConfig|null,
     *     EvalCriteriaList?: list<EvalCriteriaConfig>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
