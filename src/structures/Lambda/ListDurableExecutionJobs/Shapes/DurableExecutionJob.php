<?php

namespace Sunaoka\Aws\Structures\Lambda\ListDurableExecutionJobs\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $JobId
 * @property 'IN_PROGRESS'|'CANCELLING'|'CANCELLED'|'COMPLETED'|'FAILED'|'TIMED_OUT' $JobStatus
 * @property 'StopDurableExecutionsByFunction' $JobType
 * @property \Aws\Api\DateTimeResult $StartTimestamp
 * @property \Aws\Api\DateTimeResult|null $EndTimestamp
 * @property string|null $Qualifier
 * @property bool|null $DryRun
 */
class DurableExecutionJob extends Shape
{
    /**
     * @param array{
     *     JobId: string,
     *     JobStatus: 'IN_PROGRESS'|'CANCELLING'|'CANCELLED'|'COMPLETED'|'FAILED'|'TIMED_OUT',
     *     JobType: 'StopDurableExecutionsByFunction',
     *     StartTimestamp: \Aws\Api\DateTimeResult,
     *     EndTimestamp?: \Aws\Api\DateTimeResult|null,
     *     Qualifier?: string|null,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
