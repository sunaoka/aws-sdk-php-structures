<?php

namespace Sunaoka\Aws\Structures\Efs\CreateMountSession;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $FileSystemId
 * @property string|null $PreferredAvailabilityZoneId
 * @property list<Shapes\MountSessionEndpoint>|null $Endpoints
 */
class CreateMountSessionResponse extends Response
{
}
