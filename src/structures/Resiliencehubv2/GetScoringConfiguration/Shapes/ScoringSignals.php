<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetScoringConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property FailureModeAssessmentSignals|null $failureModeAssessment
 * @property ResilienceTestingSignals|null $resilienceTesting
 */
class ScoringSignals extends Shape
{
    /**
     * @param array{
     *     failureModeAssessment?: FailureModeAssessmentSignals|null,
     *     resilienceTesting?: ResilienceTestingSignals|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
