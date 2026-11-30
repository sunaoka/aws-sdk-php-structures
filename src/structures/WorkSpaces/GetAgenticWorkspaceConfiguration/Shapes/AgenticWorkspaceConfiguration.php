<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticWorkspaceConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<WorkspaceModel> $Models
 * @property WorkspaceAgentRuntime $AgentRuntime
 * @property list<WorkspaceAgenticConnector>|null $Connectors
 * @property list<WorkspaceAgenticContext>|null $Contexts
 * @property WorkspaceEnforcedPolicyAssociation|null $WorkspaceEnforcedPolicy
 * @property AgentEnforcedPolicyAssociation|null $AgentEnforcedPolicy
 * @property AgenticRuntimeState|null $AgenticRuntimeState
 */
class AgenticWorkspaceConfiguration extends Shape
{
    /**
     * @param array{
     *     Models: list<WorkspaceModel>,
     *     AgentRuntime: WorkspaceAgentRuntime,
     *     Connectors?: list<WorkspaceAgenticConnector>|null,
     *     Contexts?: list<WorkspaceAgenticContext>|null,
     *     WorkspaceEnforcedPolicy?: WorkspaceEnforcedPolicyAssociation|null,
     *     AgentEnforcedPolicy?: AgentEnforcedPolicyAssociation|null,
     *     AgenticRuntimeState?: AgenticRuntimeState|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
