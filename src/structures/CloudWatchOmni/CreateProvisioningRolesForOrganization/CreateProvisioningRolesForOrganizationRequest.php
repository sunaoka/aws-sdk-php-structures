<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateProvisioningRolesForOrganization;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $domainId
 * @property string $targetAccountId
 * @property Shapes\SpaceDataAccessRoleConfiguration|null $spaceDataAccessRoleConfiguration
 * @property Shapes\AgentCoreEvaluationRoleConfiguration|null $agentCoreEvaluationRoleConfiguration
 * @property string|null $clientToken
 */
class CreateProvisioningRolesForOrganizationRequest extends Request
{
    /**
     * @param array{
     *     domainId: string,
     *     targetAccountId: string,
     *     spaceDataAccessRoleConfiguration?: Shapes\SpaceDataAccessRoleConfiguration|null,
     *     agentCoreEvaluationRoleConfiguration?: Shapes\AgentCoreEvaluationRoleConfiguration|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
