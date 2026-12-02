<?php

namespace Sunaoka\Aws\Structures\Iam\EnableWorkloadIdentityProviderOutboundSigner;

trait EnableWorkloadIdentityProviderOutboundSignerTrait
{
    /**
     * @param EnableWorkloadIdentityProviderOutboundSignerRequest $args
     * @return EnableWorkloadIdentityProviderOutboundSignerResponse
     */
    public function enableWorkloadIdentityProviderOutboundSigner(EnableWorkloadIdentityProviderOutboundSignerRequest $args)
    {
        $result = parent::enableWorkloadIdentityProviderOutboundSigner($args->toArray());
        return new EnableWorkloadIdentityProviderOutboundSignerResponse($result->toArray());
    }
}
