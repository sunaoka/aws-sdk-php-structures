<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $version
 * @property 'DEFAULT'|'ALLOW'|'DRAIN'|'CANCEL'|'DECOMMISSION' $action
 * @property 'IN_PROGRESS'|'PENDING_MULTI_REGION_SYNC'|'COMPLETE'|'FAILED' $status
 * @property string|null $statusReason
 */
class VersionEntryResponse extends Shape
{
    /**
     * @param array{
     *     version: string,
     *     action: 'DEFAULT'|'ALLOW'|'DRAIN'|'CANCEL'|'DECOMMISSION',
     *     status: 'IN_PROGRESS'|'PENDING_MULTI_REGION_SYNC'|'COMPLETE'|'FAILED',
     *     statusReason?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
