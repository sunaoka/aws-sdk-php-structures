<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProvider;

trait CreateWorkloadIdentityProviderTrait
{
    /**
     * @param CreateWorkloadIdentityProviderRequest $args
     * @return CreateWorkloadIdentityProviderResponse
     */
    public function createWorkloadIdentityProvider(CreateWorkloadIdentityProviderRequest $args)
    {
        $result = parent::createWorkloadIdentityProvider($args->toArray());
        return new CreateWorkloadIdentityProviderResponse($result->toArray());
    }
}
