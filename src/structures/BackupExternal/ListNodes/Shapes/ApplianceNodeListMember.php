<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListNodes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ApplianceArn
 * @property string $NodeArn
 * @property string $IpAddress
 * @property 'EC2'|'VMWARE' $EnvironmentType
 * @property 'PENDING_VERIFICATION'|'PENDING_NODE_ADDITION'|'AVAILABLE'|'FAILED'|'UPDATING'|'DELETING'|'DELETED' $NodeManagementStatus
 * @property 'UNKNOWN'|'HEALTHY'|'WARNING'|'CRITICAL'|null $HealthStatus
 * @property list<Notification>|null $Notifications
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $DeletedAt
 * @property string|null $SoftwareVersion
 */
class ApplianceNodeListMember extends Shape
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     NodeArn: string,
     *     IpAddress: string,
     *     EnvironmentType: 'EC2'|'VMWARE',
     *     NodeManagementStatus: 'PENDING_VERIFICATION'|'PENDING_NODE_ADDITION'|'AVAILABLE'|'FAILED'|'UPDATING'|'DELETING'|'DELETED',
     *     HealthStatus?: 'UNKNOWN'|'HEALTHY'|'WARNING'|'CRITICAL'|null,
     *     Notifications?: list<Notification>|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     DeletedAt?: \Aws\Api\DateTimeResult|null,
     *     SoftwareVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
