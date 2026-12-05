<?php

namespace Sunaoka\Aws\Structures\Wickr\GetServerlessDataRetentionResources;

trait GetServerlessDataRetentionResourcesTrait
{
    /**
     * @param GetServerlessDataRetentionResourcesRequest $args
     * @return GetServerlessDataRetentionResourcesResponse
     */
    public function getServerlessDataRetentionResources(GetServerlessDataRetentionResourcesRequest $args)
    {
        $result = parent::getServerlessDataRetentionResources($args->toArray());
        return new GetServerlessDataRetentionResourcesResponse($result->toArray());
    }
}
