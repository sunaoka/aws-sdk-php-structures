<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDeploymentsForEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DeploymentGitSource|null $GitSource
 * @property DeploymentManualUploadSource|null $ManualUploadSource
 */
class DeploymentSourceConfig extends Shape
{
    /**
     * @param array{
     *     GitSource?: DeploymentGitSource|null,
     *     ManualUploadSource?: DeploymentManualUploadSource|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
