<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviderOutboundSigners;

trait ListWorkloadIdentityProviderOutboundSignersTrait
{
    /**
     * @param ListWorkloadIdentityProviderOutboundSignersRequest $args
     * @return ListWorkloadIdentityProviderOutboundSignersResponse
     */
    public function listWorkloadIdentityProviderOutboundSigners(ListWorkloadIdentityProviderOutboundSignersRequest $args)
    {
        $result = parent::listWorkloadIdentityProviderOutboundSigners($args->toArray());
        return new ListWorkloadIdentityProviderOutboundSignersResponse($result->toArray());
    }
}
