<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetResilienceScore\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'FAILURE_MODE_FINDING_SEVERITY'|'FAILURE_MODE_FINDING_RESOLUTION_RATE'|'POLICY_ACHIEVABILITY'|'FAILURE_MODE_ASSESSMENT_RECENCY'|'TEST_RUN_SUCCESS_RATE' $name
 * @property int $weight
 * @property 'SCORED'|'INSUFFICIENT_DATA' $status
 * @property double|null $subScore
 * @property ScoreSignalDetails|null $details
 */
class ScoreSignal extends Shape
{
    /**
     * @param array{
     *     name: 'FAILURE_MODE_FINDING_SEVERITY'|'FAILURE_MODE_FINDING_RESOLUTION_RATE'|'POLICY_ACHIEVABILITY'|'FAILURE_MODE_ASSESSMENT_RECENCY'|'TEST_RUN_SUCCESS_RATE',
     *     weight: int,
     *     status: 'SCORED'|'INSUFFICIENT_DATA',
     *     subScore?: double|null,
     *     details?: ScoreSignalDetails|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
