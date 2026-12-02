<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\CreateRegistryRecord\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $clusterArn
 * @property string $namespace
 * @property string $deploymentName
 * @property string|null $serviceAccountName
 * @property string $workloadType
 * @property string|null $workloadIdentityTemplateArn
 */
class EksDeploymentSourceDetails extends Shape
{
    /**
     * @param array{
     *     clusterArn: string,
     *     namespace: string,
     *     deploymentName: string,
     *     serviceAccountName?: string|null,
     *     workloadType: string,
     *     workloadIdentityTemplateArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
