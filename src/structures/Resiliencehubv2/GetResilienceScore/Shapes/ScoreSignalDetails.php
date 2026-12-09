<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetResilienceScore\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property FailureModeFindingSeverityDetails|null $failureModeFindingSeverity
 * @property FailureModeFindingResolutionRateDetails|null $failureModeFindingResolutionRate
 * @property TestRunSuccessRateDetails|null $testRunSuccessRate
 */
class ScoreSignalDetails extends Shape
{
    /**
     * @param array{
     *     failureModeFindingSeverity?: FailureModeFindingSeverityDetails|null,
     *     failureModeFindingResolutionRate?: FailureModeFindingResolutionRateDetails|null,
     *     testRunSuccessRate?: TestRunSuccessRateDetails|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
