<?php

namespace Sunaoka\Aws\Structures\Ec2\EnableAwsOrganizationsFeature;

trait EnableAwsOrganizationsFeatureTrait
{
    /**
     * @param EnableAwsOrganizationsFeatureRequest $args
     * @return EnableAwsOrganizationsFeatureResponse
     */
    public function enableAwsOrganizationsFeature(EnableAwsOrganizationsFeatureRequest $args)
    {
        $result = parent::enableAwsOrganizationsFeature($args->toArray());
        return new EnableAwsOrganizationsFeatureResponse($result->toArray());
    }
}
