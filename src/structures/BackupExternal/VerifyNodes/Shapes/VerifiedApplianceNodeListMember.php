<?php

namespace Sunaoka\Aws\Structures\BackupExternal\VerifyNodes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $NodeArn
 * @property 'PENDING_VERIFICATION'|'PENDING_NODE_ADDITION'|'AVAILABLE'|'FAILED'|'UPDATING'|'DELETING'|'DELETED' $NodeManagementStatus
 */
class VerifiedApplianceNodeListMember extends Shape
{
    /**
     * @param array{
     *     NodeArn: string,
     *     NodeManagementStatus: 'PENDING_VERIFICATION'|'PENDING_NODE_ADDITION'|'AVAILABLE'|'FAILED'|'UPDATING'|'DELETING'|'DELETED'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
