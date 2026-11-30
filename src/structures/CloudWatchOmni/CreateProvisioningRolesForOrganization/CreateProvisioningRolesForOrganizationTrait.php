<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateProvisioningRolesForOrganization;

trait CreateProvisioningRolesForOrganizationTrait
{
    /**
     * @param CreateProvisioningRolesForOrganizationRequest $args
     * @return CreateProvisioningRolesForOrganizationResponse
     */
    public function createProvisioningRolesForOrganization(CreateProvisioningRolesForOrganizationRequest $args)
    {
        $result = parent::createProvisioningRolesForOrganization($args->toArray());
        return new CreateProvisioningRolesForOrganizationResponse($result->toArray());
    }
}
