<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $caseId
 * @property string|null $sessionId
 * @property 'COMPLETED'|'TARGET_ERROR'|'TIMED_OUT'|'NOT_RUN' $executionStatus
 * @property 'TARGET_INVOKE_ERROR'|'TARGET_RESPONSE_INVALID'|'TURN_TIME_LIMIT'|'RUN_STOPPED'|'SCORING_THROTTLED'|'SCORING_ERROR'|'EVALUATOR_ERROR'|'SPANS_MISSING'|null $statusReason
 * @property list<CaseTurn>|null $turns
 * @property list<CaseEvaluatorResult>|null $evaluators
 */
class ExperimentCaseResult extends Shape
{
    /**
     * @param array{
     *     caseId: string,
     *     sessionId?: string|null,
     *     executionStatus: 'COMPLETED'|'TARGET_ERROR'|'TIMED_OUT'|'NOT_RUN',
     *     statusReason?: 'TARGET_INVOKE_ERROR'|'TARGET_RESPONSE_INVALID'|'TURN_TIME_LIMIT'|'RUN_STOPPED'|'SCORING_THROTTLED'|'SCORING_ERROR'|'EVALUATOR_ERROR'|'SPANS_MISSING'|null,
     *     turns?: list<CaseTurn>|null,
     *     evaluators?: list<CaseEvaluatorResult>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
