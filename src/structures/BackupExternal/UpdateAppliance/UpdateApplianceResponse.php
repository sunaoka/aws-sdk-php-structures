<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateAppliance;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ApplianceArn
 * @property string|null $ApplianceName
 * @property 'PENDING'|'RUNNING'|'PAUSED'|null $ApplianceOperationMode
 */
class UpdateApplianceResponse extends Response
{
}
