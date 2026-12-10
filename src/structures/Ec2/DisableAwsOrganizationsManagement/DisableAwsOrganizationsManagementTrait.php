<?php

namespace Sunaoka\Aws\Structures\Ec2\DisableAwsOrganizationsManagement;

trait DisableAwsOrganizationsManagementTrait
{
    /**
     * @param DisableAwsOrganizationsManagementRequest $args
     * @return DisableAwsOrganizationsManagementResponse
     */
    public function disableAwsOrganizationsManagement(DisableAwsOrganizationsManagementRequest $args)
    {
        $result = parent::disableAwsOrganizationsManagement($args->toArray());
        return new DisableAwsOrganizationsManagementResponse($result->toArray());
    }
}
