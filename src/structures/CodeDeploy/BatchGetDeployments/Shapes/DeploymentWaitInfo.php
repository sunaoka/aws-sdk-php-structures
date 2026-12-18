<?php

namespace Sunaoka\Aws\Structures\CodeDeploy\BatchGetDeployments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'TARGET_BUSY' $reason
 * @property string|null $waitingBehindDeploymentId
 */
class DeploymentWaitInfo extends Shape
{
    /**
     * @param array{
     *     reason: 'TARGET_BUSY',
     *     waitingBehindDeploymentId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
