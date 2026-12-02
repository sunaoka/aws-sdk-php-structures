<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistryRecord\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AgentCoreRuntimeProtocolConfiguration|null $protocolConfiguration
 * @property AuthorizerConfiguration|null $authorizerConfiguration
 * @property WorkloadIdentityDetails|null $workloadIdentityDetails
 * @property string|null $workloadIdentityTemplateArn
 */
class AgentCoreRuntimeSourceDetails extends Shape
{
    /**
     * @param array{
     *     protocolConfiguration?: AgentCoreRuntimeProtocolConfiguration|null,
     *     authorizerConfiguration?: AuthorizerConfiguration|null,
     *     workloadIdentityDetails?: WorkloadIdentityDetails|null,
     *     workloadIdentityTemplateArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
