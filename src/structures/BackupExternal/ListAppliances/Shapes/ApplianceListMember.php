<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListAppliances\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ApplianceArn
 * @property string $ApplianceName
 * @property 'EC2'|'VMWARE' $EnvironmentType
 * @property 'PENDING'|'AVAILABLE'|'DELETING'|'DELETED'|'UPDATING'|'DELETE_FAILED'|'DISCONNECTED'|'SUSPENDED' $ApplianceManagementStatus
 * @property 'PENDING'|'RUNNING'|'PAUSED' $ApplianceOperationMode
 * @property 'UNKNOWN'|'HEALTHY'|'WARNING'|'CRITICAL'|null $HealthStatus
 * @property list<Notification>|null $Notifications
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $DeletedAt
 * @property \Aws\Api\DateTimeResult|null $PatchedAt
 */
class ApplianceListMember extends Shape
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     ApplianceName: string,
     *     EnvironmentType: 'EC2'|'VMWARE',
     *     ApplianceManagementStatus: 'PENDING'|'AVAILABLE'|'DELETING'|'DELETED'|'UPDATING'|'DELETE_FAILED'|'DISCONNECTED'|'SUSPENDED',
     *     ApplianceOperationMode: 'PENDING'|'RUNNING'|'PAUSED',
     *     HealthStatus?: 'UNKNOWN'|'HEALTHY'|'WARNING'|'CRITICAL'|null,
     *     Notifications?: list<Notification>|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     DeletedAt?: \Aws\Api\DateTimeResult|null,
     *     PatchedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
