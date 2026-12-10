<?php

namespace Sunaoka\Aws\Structures\Ec2\EnableAwsOrganizationsManagement;

trait EnableAwsOrganizationsManagementTrait
{
    /**
     * @param EnableAwsOrganizationsManagementRequest $args
     * @return EnableAwsOrganizationsManagementResponse
     */
    public function enableAwsOrganizationsManagement(EnableAwsOrganizationsManagementRequest $args)
    {
        $result = parent::enableAwsOrganizationsManagement($args->toArray());
        return new EnableAwsOrganizationsManagementResponse($result->toArray());
    }
}
