<?php

namespace Sunaoka\Aws\Structures\Lambda\ListDurableExecutionJobs;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $FunctionName
 * @property string|null $Qualifier
 * @property list<'IN_PROGRESS'|'CANCELLING'|'CANCELLED'|'COMPLETED'|'FAILED'|'TIMED_OUT'>|null $JobStatuses
 * @property 'StopDurableExecutionsByFunction'|null $JobType
 * @property bool|null $DryRun
 * @property string|null $Marker
 * @property int<1, 1000>|null $MaxItems
 */
class ListDurableExecutionJobsRequest extends Request
{
    /**
     * @param array{
     *     FunctionName: string,
     *     Qualifier?: string|null,
     *     JobStatuses?: list<'IN_PROGRESS'|'CANCELLING'|'CANCELLED'|'COMPLETED'|'FAILED'|'TIMED_OUT'>|null,
     *     JobType?: 'StopDurableExecutionsByFunction'|null,
     *     DryRun?: bool|null,
     *     Marker?: string|null,
     *     MaxItems?: int<1, 1000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
