<?php

namespace Sunaoka\Aws\Structures\Iam\UpdateWorkloadIdentityProviderOutboundSigner;

trait UpdateWorkloadIdentityProviderOutboundSignerTrait
{
    /**
     * @param UpdateWorkloadIdentityProviderOutboundSignerRequest $args
     * @return UpdateWorkloadIdentityProviderOutboundSignerResponse
     */
    public function updateWorkloadIdentityProviderOutboundSigner(UpdateWorkloadIdentityProviderOutboundSignerRequest $args)
    {
        $result = parent::updateWorkloadIdentityProviderOutboundSigner($args->toArray());
        return new UpdateWorkloadIdentityProviderOutboundSignerResponse($result->toArray());
    }
}
