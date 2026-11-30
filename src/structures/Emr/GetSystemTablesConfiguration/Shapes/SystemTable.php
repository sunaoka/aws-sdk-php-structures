<?php

namespace Sunaoka\Aws\Structures\Emr\GetSystemTablesConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'JOB_RUNS'|'JOB_LIFECYCLE'|'SESSIONS'|'SESSION_LIFECYCLE' $TableType
 * @property 'DISABLED'|'PROVISIONING'|'ACTIVE'|'FAILED' $Status
 * @property string|null $StatusReason
 */
class SystemTable extends Shape
{
    /**
     * @param array{
     *     TableType: 'JOB_RUNS'|'JOB_LIFECYCLE'|'SESSIONS'|'SESSION_LIFECYCLE',
     *     Status: 'DISABLED'|'PROVISIONING'|'ACTIVE'|'FAILED',
     *     StatusReason?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
