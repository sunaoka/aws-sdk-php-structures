<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $BranchName
 * @property string $BranchArn
 * @property DeploymentBranchBackend|null $Backend
 */
class DeploymentBranch extends Shape
{
    /**
     * @param array{
     *     BranchName: string,
     *     BranchArn: string,
     *     Backend?: DeploymentBranchBackend|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
