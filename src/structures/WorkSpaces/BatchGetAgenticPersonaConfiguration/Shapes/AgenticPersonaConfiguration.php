<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticPersonaConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property string $AgentRuntimeId
 * @property list<string> $ModelIds
 * @property list<string>|null $AgenticConnectorIds
 * @property list<string>|null $AgenticContextIds
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property string|null $WorkspaceEnforcedPolicyId
 * @property string|null $AgentEnforcedPolicyId
 */
class AgenticPersonaConfiguration extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     AgentRuntimeId: string,
     *     ModelIds: list<string>,
     *     AgenticConnectorIds?: list<string>|null,
     *     AgenticContextIds?: list<string>|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     WorkspaceEnforcedPolicyId?: string|null,
     *     AgentEnforcedPolicyId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
