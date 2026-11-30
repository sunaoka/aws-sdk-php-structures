<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListSSERegions;

trait ListSSERegionsTrait
{
    /**
     * @param ListSSERegionsRequest $args
     * @return ListSSERegionsResponse
     */
    public function listSSERegions(ListSSERegionsRequest $args)
    {
        $result = parent::listSSERegions($args->toArray());
        return new ListSSERegionsResponse($result->toArray());
    }
}
