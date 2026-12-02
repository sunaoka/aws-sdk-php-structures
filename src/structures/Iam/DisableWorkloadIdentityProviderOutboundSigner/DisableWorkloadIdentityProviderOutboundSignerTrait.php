<?php

namespace Sunaoka\Aws\Structures\Iam\DisableWorkloadIdentityProviderOutboundSigner;

trait DisableWorkloadIdentityProviderOutboundSignerTrait
{
    /**
     * @param DisableWorkloadIdentityProviderOutboundSignerRequest $args
     * @return DisableWorkloadIdentityProviderOutboundSignerResponse
     */
    public function disableWorkloadIdentityProviderOutboundSigner(DisableWorkloadIdentityProviderOutboundSignerRequest $args)
    {
        $result = parent::disableWorkloadIdentityProviderOutboundSigner($args->toArray());
        return new DisableWorkloadIdentityProviderOutboundSignerResponse($result->toArray());
    }
}
