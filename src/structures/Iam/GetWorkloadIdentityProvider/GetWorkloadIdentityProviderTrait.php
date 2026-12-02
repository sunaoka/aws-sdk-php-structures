<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityProvider;

trait GetWorkloadIdentityProviderTrait
{
    /**
     * @param GetWorkloadIdentityProviderRequest $args
     * @return GetWorkloadIdentityProviderResponse
     */
    public function getWorkloadIdentityProvider(GetWorkloadIdentityProviderRequest $args)
    {
        $result = parent::getWorkloadIdentityProvider($args->toArray());
        return new GetWorkloadIdentityProviderResponse($result->toArray());
    }
}
