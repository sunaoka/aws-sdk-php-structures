<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistryRecord\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AgentCoreRuntimeSourceDetails|null $agentcoreRuntime
 * @property AgentCoreGatewaySourceDetails|null $agentcoreGateway
 * @property QuickAgentSourceDetails|null $quickAgent
 * @property DevOpsAgentAgentSpaceSourceDetails|null $devopsAgentAgentSpace
 * @property EksDeploymentSourceDetails|null $eksDeployment
 */
class SourceDetails extends Shape
{
    /**
     * @param array{
     *     agentcoreRuntime?: AgentCoreRuntimeSourceDetails|null,
     *     agentcoreGateway?: AgentCoreGatewaySourceDetails|null,
     *     quickAgent?: QuickAgentSourceDetails|null,
     *     devopsAgentAgentSpace?: DevOpsAgentAgentSpaceSourceDetails|null,
     *     eksDeployment?: EksDeploymentSourceDetails|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
