<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAppliance;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ApplianceArn
 * @property string $ApplianceName
 * @property 'EC2'|'VMWARE' $EnvironmentType
 * @property string $ApplianceIamRoleArn
 * @property int $NodeFaultTolerance
 * @property Shapes\ApplianceNetworkConfigurationForGetAppliance $NetworkConfiguration
 * @property 'PENDING'|'AVAILABLE'|'DELETING'|'DELETED'|'UPDATING'|'DELETE_FAILED'|'DISCONNECTED'|'SUSPENDED' $ApplianceManagementStatus
 * @property 'PENDING'|'RUNNING'|'PAUSED' $ApplianceOperationMode
 * @property 'UNKNOWN'|'HEALTHY'|'WARNING'|'CRITICAL'|null $HealthStatus
 * @property list<Shapes\Notification>|null $Notifications
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $DeletedAt
 * @property \Aws\Api\DateTimeResult|null $PatchedAt
 * @property string|null $SoftwareVersion
 * @property array<string, string>|null $Tags
 */
class GetApplianceResponse extends Response
{
}
