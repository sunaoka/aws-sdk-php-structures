<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityProvider;

trait DeleteWorkloadIdentityProviderTrait
{
    /**
     * @param DeleteWorkloadIdentityProviderRequest $args
     * @return DeleteWorkloadIdentityProviderResponse
     */
    public function deleteWorkloadIdentityProvider(DeleteWorkloadIdentityProviderRequest $args)
    {
        $result = parent::deleteWorkloadIdentityProvider($args->toArray());
        return new DeleteWorkloadIdentityProviderResponse($result->toArray());
    }
}
