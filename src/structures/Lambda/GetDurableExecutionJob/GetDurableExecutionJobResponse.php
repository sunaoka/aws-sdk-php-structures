<?php

namespace Sunaoka\Aws\Structures\Lambda\GetDurableExecutionJob;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $JobId
 * @property 'IN_PROGRESS'|'CANCELLING'|'CANCELLED'|'COMPLETED'|'FAILED'|'TIMED_OUT' $JobStatus
 * @property 'StopDurableExecutionsByFunction' $JobType
 * @property \Aws\Api\DateTimeResult $StartTimestamp
 * @property \Aws\Api\DateTimeResult|null $EndTimestamp
 * @property string|null $FailureReason
 * @property Shapes\StopDurableExecutionsByFunctionDetails|null $StopDurableExecutionsByFunctionDetails
 */
class GetDurableExecutionJobResponse extends Response
{
}
