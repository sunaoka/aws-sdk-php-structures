<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviders;

trait ListWorkloadIdentityProvidersTrait
{
    /**
     * @param ListWorkloadIdentityProvidersRequest $args
     * @return ListWorkloadIdentityProvidersResponse
     */
    public function listWorkloadIdentityProviders(ListWorkloadIdentityProvidersRequest $args)
    {
        $result = parent::listWorkloadIdentityProviders($args->toArray());
        return new ListWorkloadIdentityProvidersResponse($result->toArray());
    }
}
