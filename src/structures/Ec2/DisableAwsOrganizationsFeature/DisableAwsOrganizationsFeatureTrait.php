<?php

namespace Sunaoka\Aws\Structures\Ec2\DisableAwsOrganizationsFeature;

trait DisableAwsOrganizationsFeatureTrait
{
    /**
     * @param DisableAwsOrganizationsFeatureRequest $args
     * @return DisableAwsOrganizationsFeatureResponse
     */
    public function disableAwsOrganizationsFeature(DisableAwsOrganizationsFeatureRequest $args)
    {
        $result = parent::disableAwsOrganizationsFeature($args->toArray());
        return new DisableAwsOrganizationsFeatureResponse($result->toArray());
    }
}
