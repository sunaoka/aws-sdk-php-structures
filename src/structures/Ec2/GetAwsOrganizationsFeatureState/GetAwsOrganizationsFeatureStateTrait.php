<?php

namespace Sunaoka\Aws\Structures\Ec2\GetAwsOrganizationsFeatureState;

trait GetAwsOrganizationsFeatureStateTrait
{
    /**
     * @param GetAwsOrganizationsFeatureStateRequest $args
     * @return GetAwsOrganizationsFeatureStateResponse
     */
    public function getAwsOrganizationsFeatureState(GetAwsOrganizationsFeatureStateRequest $args)
    {
        $result = parent::getAwsOrganizationsFeatureState($args->toArray());
        return new GetAwsOrganizationsFeatureStateResponse($result->toArray());
    }
}
