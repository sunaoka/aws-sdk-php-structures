<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateAgenticPersonaConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $Name
 * @property string|null $Description
 * @property list<string> $ModelIds
 * @property list<string>|null $AgenticConnectorIds
 * @property list<string>|null $AgenticContextIds
 * @property string|null $WorkspaceEnforcedPolicyId
 * @property string|null $AgentEnforcedPolicyId
 * @property 'SELF_MANAGED'|'AMAZON_MANAGED'|null $AgenticManagementMode
 * @property list<Shapes\Tag>|null $Tags
 */
class CreateAgenticPersonaConfigurationRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     Name: string,
     *     Description?: string|null,
     *     ModelIds: list<string>,
     *     AgenticConnectorIds?: list<string>|null,
     *     AgenticContextIds?: list<string>|null,
     *     WorkspaceEnforcedPolicyId?: string|null,
     *     AgentEnforcedPolicyId?: string|null,
     *     AgenticManagementMode?: 'SELF_MANAGED'|'AMAZON_MANAGED'|null,
     *     Tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
