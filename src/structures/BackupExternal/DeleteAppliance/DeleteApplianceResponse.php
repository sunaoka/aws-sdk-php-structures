<?php

namespace Sunaoka\Aws\Structures\BackupExternal\DeleteAppliance;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ApplianceArn
 * @property 'PENDING'|'AVAILABLE'|'DELETING'|'DELETED'|'UPDATING'|'DELETE_FAILED'|'DISCONNECTED'|'SUSPENDED' $ApplianceManagementStatus
 */
class DeleteApplianceResponse extends Response
{
}
