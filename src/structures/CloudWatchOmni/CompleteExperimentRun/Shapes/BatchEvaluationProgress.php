<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $batchEvaluationArn
 * @property int|null $totalSessions
 * @property int|null $sessionsCompleted
 * @property int|null $sessionsInProgress
 * @property int|null $sessionsFailed
 * @property int|null $sessionsIgnored
 */
class BatchEvaluationProgress extends Shape
{
    /**
     * @param array{
     *     batchEvaluationArn?: string|null,
     *     totalSessions?: int|null,
     *     sessionsCompleted?: int|null,
     *     sessionsInProgress?: int|null,
     *     sessionsFailed?: int|null,
     *     sessionsIgnored?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
