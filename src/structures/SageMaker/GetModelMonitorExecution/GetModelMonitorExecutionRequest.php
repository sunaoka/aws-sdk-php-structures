<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetModelMonitorExecution;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ModelMonitorConfigNameOrArn
 * @property \Aws\Api\DateTimeResult $ScheduledAt
 */
class GetModelMonitorExecutionRequest extends Request
{
    /**
     * @param array{
     *     ModelMonitorConfigNameOrArn: string,
     *     ScheduledAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
