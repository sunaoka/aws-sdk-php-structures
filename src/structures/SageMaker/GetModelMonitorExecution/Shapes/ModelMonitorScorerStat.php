<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetModelMonitorExecution\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $EvaluatorArn
 * @property int<0, max>|null $ScorerInvocationsRun
 * @property int<0, max>|null $ScorerInvocationsSucceeded
 * @property int<0, max>|null $ScorerInvocationsFailed
 * @property string|null $FailureKind
 */
class ModelMonitorScorerStat extends Shape
{
    /**
     * @param array{
     *     EvaluatorArn?: string|null,
     *     ScorerInvocationsRun?: int<0, max>|null,
     *     ScorerInvocationsSucceeded?: int<0, max>|null,
     *     ScorerInvocationsFailed?: int<0, max>|null,
     *     FailureKind?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
