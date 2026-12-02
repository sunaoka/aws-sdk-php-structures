<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\QuarantineRegisteredWorkload;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $registryArn
 * @property string $recordArn
 * @property string $recordId
 * @property 'QUARANTINING'|'QUARANTINED'|'UNQUARANTINING' $quarantineStatus
 * @property string $reason
 * @property \Aws\Api\DateTimeResult $quarantineRequestedAt
 */
class QuarantineRegisteredWorkloadResponse extends Response
{
}
