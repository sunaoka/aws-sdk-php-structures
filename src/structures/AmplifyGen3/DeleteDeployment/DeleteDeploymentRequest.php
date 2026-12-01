<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $DeploymentId
 */
class DeleteDeploymentRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     DeploymentId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
