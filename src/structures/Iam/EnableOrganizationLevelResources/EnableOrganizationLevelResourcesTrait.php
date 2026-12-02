<?php

namespace Sunaoka\Aws\Structures\Iam\EnableOrganizationLevelResources;

trait EnableOrganizationLevelResourcesTrait
{
    /**
     * @param EnableOrganizationLevelResourcesRequest $args
     * @return EnableOrganizationLevelResourcesResponse
     */
    public function enableOrganizationLevelResources(EnableOrganizationLevelResourcesRequest $args)
    {
        $result = parent::enableOrganizationLevelResources($args->toArray());
        return new EnableOrganizationLevelResourcesResponse($result->toArray());
    }
}
