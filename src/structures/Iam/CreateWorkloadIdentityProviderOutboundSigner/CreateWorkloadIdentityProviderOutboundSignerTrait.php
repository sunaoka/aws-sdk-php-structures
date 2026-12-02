<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProviderOutboundSigner;

trait CreateWorkloadIdentityProviderOutboundSignerTrait
{
    /**
     * @param CreateWorkloadIdentityProviderOutboundSignerRequest $args
     * @return CreateWorkloadIdentityProviderOutboundSignerResponse
     */
    public function createWorkloadIdentityProviderOutboundSigner(CreateWorkloadIdentityProviderOutboundSignerRequest $args)
    {
        $result = parent::createWorkloadIdentityProviderOutboundSigner($args->toArray());
        return new CreateWorkloadIdentityProviderOutboundSignerResponse($result->toArray());
    }
}
