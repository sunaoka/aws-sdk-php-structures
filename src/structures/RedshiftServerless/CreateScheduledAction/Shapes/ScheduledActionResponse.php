<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateScheduledAction\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $scheduledActionName
 * @property Schedule|null $schedule
 * @property string|null $scheduledActionDescription
 * @property list<\Aws\Api\DateTimeResult>|null $nextInvocations
 * @property string|null $roleArn
 * @property 'ACTIVE'|'DISABLED'|null $state
 * @property \Aws\Api\DateTimeResult|null $startTime
 * @property \Aws\Api\DateTimeResult|null $endTime
 * @property TargetAction|null $targetAction
 * @property string|null $namespaceName
 * @property string|null $scheduledActionUuid
 */
class ScheduledActionResponse extends Shape
{
    /**
     * @param array{
     *     scheduledActionName?: string|null,
     *     schedule?: Schedule|null,
     *     scheduledActionDescription?: string|null,
     *     nextInvocations?: list<\Aws\Api\DateTimeResult>|null,
     *     roleArn?: string|null,
     *     state?: 'ACTIVE'|'DISABLED'|null,
     *     startTime?: \Aws\Api\DateTimeResult|null,
     *     endTime?: \Aws\Api\DateTimeResult|null,
     *     targetAction?: TargetAction|null,
     *     namespaceName?: string|null,
     *     scheduledActionUuid?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
