<?php

namespace Sunaoka\Aws\Structures\Wickr\PutServerlessDataRetentionResources;

trait PutServerlessDataRetentionResourcesTrait
{
    /**
     * @param PutServerlessDataRetentionResourcesRequest $args
     * @return PutServerlessDataRetentionResourcesResponse
     */
    public function putServerlessDataRetentionResources(PutServerlessDataRetentionResourcesRequest $args)
    {
        $result = parent::putServerlessDataRetentionResources($args->toArray());
        return new PutServerlessDataRetentionResourcesResponse($result->toArray());
    }
}
