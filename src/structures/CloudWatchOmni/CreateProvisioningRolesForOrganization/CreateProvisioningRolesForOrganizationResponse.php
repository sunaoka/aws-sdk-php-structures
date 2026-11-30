<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateProvisioningRolesForOrganization;

use Sunaoka\Aws\Structures\Response;

/**
 * @property Shapes\ProvisioningRole $provisioningRole
 * @property Shapes\SpaceDataAccessRole $spaceDataAccessRole
 * @property Shapes\DatasetIntegrationRole $datasetIntegrationRole
 * @property Shapes\AgentCoreEvaluationRole|null $agentCoreEvaluationRole
 */
class CreateProvisioningRolesForOrganizationResponse extends Response
{
}
