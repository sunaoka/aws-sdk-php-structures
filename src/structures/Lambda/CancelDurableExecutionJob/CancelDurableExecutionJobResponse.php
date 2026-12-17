<?php

namespace Sunaoka\Aws\Structures\Lambda\CancelDurableExecutionJob;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $JobId
 * @property 'IN_PROGRESS'|'CANCELLING'|'CANCELLED'|'COMPLETED'|'FAILED'|'TIMED_OUT' $JobStatus
 * @property 'StopDurableExecutionsByFunction' $JobType
 */
class CancelDurableExecutionJobResponse extends Response
{
}
