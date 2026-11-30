<?php

namespace Sunaoka\Aws\Structures\BackupExternal\DeleteNode;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ApplianceArn
 * @property string $NodeArn
 * @property 'PENDING_VERIFICATION'|'PENDING_NODE_ADDITION'|'AVAILABLE'|'FAILED'|'UPDATING'|'DELETING'|'DELETED' $NodeManagementStatus
 */
class DeleteNodeResponse extends Response
{
}
