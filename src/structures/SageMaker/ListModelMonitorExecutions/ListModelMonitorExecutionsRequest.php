<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListModelMonitorExecutions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ModelMonitorConfigNameOrArn
 * @property 'Pending'|'InProgress'|'Completed'|'Failed'|'Stopping'|'Stopped'|null $StatusEquals
 * @property \Aws\Api\DateTimeResult|null $ScheduledAfter
 * @property \Aws\Api\DateTimeResult|null $ScheduledBefore
 * @property string|null $NextToken
 * @property int<1, 100>|null $MaxResults
 */
class ListModelMonitorExecutionsRequest extends Request
{
    /**
     * @param array{
     *     ModelMonitorConfigNameOrArn: string,
     *     StatusEquals?: 'Pending'|'InProgress'|'Completed'|'Failed'|'Stopping'|'Stopped'|null,
     *     ScheduledAfter?: \Aws\Api\DateTimeResult|null,
     *     ScheduledBefore?: \Aws\Api\DateTimeResult|null,
     *     NextToken?: string|null,
     *     MaxResults?: int<1, 100>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
