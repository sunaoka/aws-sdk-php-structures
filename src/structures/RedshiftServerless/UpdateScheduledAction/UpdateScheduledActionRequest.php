<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateScheduledAction;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $scheduledActionName
 * @property Shapes\TargetAction|null $targetAction
 * @property Shapes\Schedule|null $schedule
 * @property string|null $roleArn
 * @property bool|null $enabled
 * @property string|null $scheduledActionDescription
 * @property \Aws\Api\DateTimeResult|null $startTime
 * @property \Aws\Api\DateTimeResult|null $endTime
 */
class UpdateScheduledActionRequest extends Request
{
    /**
     * @param array{
     *     scheduledActionName: string,
     *     targetAction?: Shapes\TargetAction|null,
     *     schedule?: Shapes\Schedule|null,
     *     roleArn?: string|null,
     *     enabled?: bool|null,
     *     scheduledActionDescription?: string|null,
     *     startTime?: \Aws\Api\DateTimeResult|null,
     *     endTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
