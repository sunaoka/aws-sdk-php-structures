<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateModelMonitorConfig;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ModelMonitorConfigArn
 * @property int<1, max>|null $Version
 * @property 'Creating'|'Active'|'Inactive'|'Updating'|'Deleting'|'Failed'|'DeleteFailed'|null $Status
 */
class UpdateModelMonitorConfigResponse extends Response
{
}
