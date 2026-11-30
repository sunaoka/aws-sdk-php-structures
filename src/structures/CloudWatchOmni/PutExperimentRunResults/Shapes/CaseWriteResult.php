<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $caseId
 * @property 'PASSED'|'FAILED'|'COMPLETED'|'TARGET_ERROR'|'TIMED_OUT'|'NOT_SCORED'|'NOT_RUN' $status
 * @property 'TARGET_INVOKE_ERROR'|'TARGET_RESPONSE_INVALID'|'TURN_TIME_LIMIT'|'RUN_STOPPED'|'SCORING_THROTTLED'|'SCORING_ERROR'|'EVALUATOR_ERROR'|'SPANS_MISSING'|null $statusReason
 */
class CaseWriteResult extends Shape
{
    /**
     * @param array{
     *     caseId: string,
     *     status: 'PASSED'|'FAILED'|'COMPLETED'|'TARGET_ERROR'|'TIMED_OUT'|'NOT_SCORED'|'NOT_RUN',
     *     statusReason?: 'TARGET_INVOKE_ERROR'|'TARGET_RESPONSE_INVALID'|'TURN_TIME_LIMIT'|'RUN_STOPPED'|'SCORING_THROTTLED'|'SCORING_ERROR'|'EVALUATOR_ERROR'|'SPANS_MISSING'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
