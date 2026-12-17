<?php

namespace Sunaoka\Aws\Structures\Lambda\GetDurableExecutionJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Qualifier
 * @property list<'RUNNING'|'PAUSED'>|null $ExecutionStatuses
 * @property \Aws\Api\DateTimeResult|null $StartedBefore
 * @property bool|null $DryRun
 * @property int|null $ApproximateExecutionsToStopCount
 * @property int|null $StoppedExecutionCount
 * @property string|null $StopReason
 */
class StopDurableExecutionsByFunctionDetails extends Shape
{
    /**
     * @param array{
     *     Qualifier?: string|null,
     *     ExecutionStatuses?: list<'RUNNING'|'PAUSED'>|null,
     *     StartedBefore?: \Aws\Api\DateTimeResult|null,
     *     DryRun?: bool|null,
     *     ApproximateExecutionsToStopCount?: int|null,
     *     StoppedExecutionCount?: int|null,
     *     StopReason?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
