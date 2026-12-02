<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityProviderOutboundSigner;

trait DeleteWorkloadIdentityProviderOutboundSignerTrait
{
    /**
     * @param DeleteWorkloadIdentityProviderOutboundSignerRequest $args
     * @return DeleteWorkloadIdentityProviderOutboundSignerResponse
     */
    public function deleteWorkloadIdentityProviderOutboundSigner(DeleteWorkloadIdentityProviderOutboundSignerRequest $args)
    {
        $result = parent::deleteWorkloadIdentityProviderOutboundSigner($args->toArray());
        return new DeleteWorkloadIdentityProviderOutboundSignerResponse($result->toArray());
    }
}
