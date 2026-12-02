<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviderTags;

trait ListWorkloadIdentityProviderTagsTrait
{
    /**
     * @param ListWorkloadIdentityProviderTagsRequest $args
     * @return ListWorkloadIdentityProviderTagsResponse
     */
    public function listWorkloadIdentityProviderTags(ListWorkloadIdentityProviderTagsRequest $args)
    {
        $result = parent::listWorkloadIdentityProviderTags($args->toArray());
        return new ListWorkloadIdentityProviderTagsResponse($result->toArray());
    }
}
