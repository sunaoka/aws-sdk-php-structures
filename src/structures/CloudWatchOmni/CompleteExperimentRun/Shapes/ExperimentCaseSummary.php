<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $casesTotal
 * @property int|null $casesReported
 * @property int|null $casesDone
 * @property int|null $passed
 * @property int|null $failed
 * @property int|null $completed
 * @property int|null $targetError
 * @property int|null $timedOut
 * @property int|null $notScored
 * @property int|null $notRun
 * @property double|null $passRate
 * @property double|null $notScoredRate
 */
class ExperimentCaseSummary extends Shape
{
    /**
     * @param array{
     *     casesTotal?: int|null,
     *     casesReported?: int|null,
     *     casesDone?: int|null,
     *     passed?: int|null,
     *     failed?: int|null,
     *     completed?: int|null,
     *     targetError?: int|null,
     *     timedOut?: int|null,
     *     notScored?: int|null,
     *     notRun?: int|null,
     *     passRate?: double|null,
     *     notScoredRate?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
