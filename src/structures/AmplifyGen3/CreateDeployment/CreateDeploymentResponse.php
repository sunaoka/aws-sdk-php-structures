<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateDeployment;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $DeploymentId
 * @property string $DeploymentArn
 * @property 'QUEUED'|'IN_PROGRESS'|'SUCCEEDED'|'FAILED'|'EXPIRED'|'CANCELLED' $Status
 */
class CreateDeploymentResponse extends Response
{
}
