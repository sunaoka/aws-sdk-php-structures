<?php

namespace Sunaoka\Aws\Structures\Iam\DisableOrganizationLevelResources;

trait DisableOrganizationLevelResourcesTrait
{
    /**
     * @param DisableOrganizationLevelResourcesRequest $args
     * @return DisableOrganizationLevelResourcesResponse
     */
    public function disableOrganizationLevelResources(DisableOrganizationLevelResourcesRequest $args)
    {
        $result = parent::disableOrganizationLevelResources($args->toArray());
        return new DisableOrganizationLevelResourcesResponse($result->toArray());
    }
}
