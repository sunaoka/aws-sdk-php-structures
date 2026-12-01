<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DeploymentGitSourceRequest|null $GitSource
 * @property DeploymentManualUploadSourceRequest|null $ManualUploadSource
 */
class DeploymentSourceConfigRequest extends Shape
{
    /**
     * @param array{
     *     GitSource?: DeploymentGitSourceRequest|null,
     *     ManualUploadSource?: DeploymentManualUploadSourceRequest|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
