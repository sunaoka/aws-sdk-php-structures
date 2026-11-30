<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryRelatedResources;

trait ListInventoryRelatedResourcesTrait
{
    /**
     * @param ListInventoryRelatedResourcesRequest $args
     * @return ListInventoryRelatedResourcesResponse
     */
    public function listInventoryRelatedResources(ListInventoryRelatedResourcesRequest $args)
    {
        $result = parent::listInventoryRelatedResources($args->toArray());
        return new ListInventoryRelatedResourcesResponse($result->toArray());
    }
}
