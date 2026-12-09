<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetScoringConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property FailureModeFindingSeveritySignal|null $failureModeFindingSeverity
 * @property FailureModeFindingResolutionRateSignal|null $failureModeFindingResolutionRate
 * @property PolicyAchievabilitySignal|null $policyAchievability
 * @property FailureModeAssessmentRecencySignal|null $failureModeAssessmentRecency
 */
class FailureModeAssessmentSignals extends Shape
{
    /**
     * @param array{
     *     failureModeFindingSeverity?: FailureModeFindingSeveritySignal|null,
     *     failureModeFindingResolutionRate?: FailureModeFindingResolutionRateSignal|null,
     *     policyAchievability?: PolicyAchievabilitySignal|null,
     *     failureModeAssessmentRecency?: FailureModeAssessmentRecencySignal|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
