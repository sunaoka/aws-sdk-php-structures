<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateScheduledAction;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $scheduledActionName
 * @property Shapes\TargetAction $targetAction
 * @property Shapes\Schedule $schedule
 * @property string $roleArn
 * @property string $namespaceName
 * @property bool|null $enabled
 * @property string|null $scheduledActionDescription
 * @property \Aws\Api\DateTimeResult|null $startTime
 * @property \Aws\Api\DateTimeResult|null $endTime
 */
class CreateScheduledActionRequest extends Request
{
    /**
     * @param array{
     *     scheduledActionName: string,
     *     targetAction: Shapes\TargetAction,
     *     schedule: Shapes\Schedule,
     *     roleArn: string,
     *     namespaceName: string,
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
