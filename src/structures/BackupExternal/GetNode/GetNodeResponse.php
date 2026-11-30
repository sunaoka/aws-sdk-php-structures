<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetNode;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ApplianceArn
 * @property string $NodeArn
 * @property string $IpAddress
 * @property 'EC2'|'VMWARE' $EnvironmentType
 * @property 'PENDING_VERIFICATION'|'PENDING_NODE_ADDITION'|'AVAILABLE'|'FAILED'|'UPDATING'|'DELETING'|'DELETED' $NodeManagementStatus
 * @property 'UNKNOWN'|'HEALTHY'|'WARNING'|'CRITICAL'|null $HealthStatus
 * @property list<Shapes\Notification>|null $Notifications
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $DeletedAt
 * @property string|null $SoftwareVersion
 * @property array<string, string>|null $Tags
 */
class GetNodeResponse extends Response
{
}
