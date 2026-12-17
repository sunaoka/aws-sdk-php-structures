<?php

namespace Sunaoka\Aws\Structures\Lambda\StopDurableExecutionsByFunction;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $JobId
 * @property 'IN_PROGRESS'|'CANCELLING'|'CANCELLED'|'COMPLETED'|'FAILED'|'TIMED_OUT' $JobStatus
 * @property 'StopDurableExecutionsByFunction' $JobType
 * @property \Aws\Api\DateTimeResult $StartTimestamp
 */
class StopDurableExecutionsByFunctionResponse extends Response
{
}
