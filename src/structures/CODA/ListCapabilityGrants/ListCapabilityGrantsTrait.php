<?php

namespace Sunaoka\Aws\Structures\CODA\ListCapabilityGrants;

trait ListCapabilityGrantsTrait
{
    /**
     * @param ListCapabilityGrantsRequest $args
     * @return ListCapabilityGrantsResponse
     */
    public function listCapabilityGrants(ListCapabilityGrantsRequest $args)
    {
        $result = parent::listCapabilityGrants($args->toArray());
        return new ListCapabilityGrantsResponse($result->toArray());
    }
}
