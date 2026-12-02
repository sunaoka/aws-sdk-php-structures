<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UnquarantineRegisteredWorkload;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $registryArn
 * @property string $recordArn
 * @property string $recordId
 * @property 'QUARANTINING'|'QUARANTINED'|'UNQUARANTINING' $quarantineStatus
 */
class UnquarantineRegisteredWorkloadResponse extends Response
{
}
