<?php

namespace Sunaoka\Aws\Structures\Assurance\ListControlResources;

trait ListControlResourcesTrait
{
    /**
     * @param ListControlResourcesRequest $args
     * @return ListControlResourcesResponse
     */
    public function listControlResources(ListControlResourcesRequest $args)
    {
        $result = parent::listControlResources($args->toArray());
        return new ListControlResourcesResponse($result->toArray());
    }
}
