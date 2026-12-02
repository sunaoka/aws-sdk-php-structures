<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityProviderResourcePolicy;

trait GetWorkloadIdentityProviderResourcePolicyTrait
{
    /**
     * @param GetWorkloadIdentityProviderResourcePolicyRequest $args
     * @return GetWorkloadIdentityProviderResourcePolicyResponse
     */
    public function getWorkloadIdentityProviderResourcePolicy(GetWorkloadIdentityProviderResourcePolicyRequest $args)
    {
        $result = parent::getWorkloadIdentityProviderResourcePolicy($args->toArray());
        return new GetWorkloadIdentityProviderResourcePolicyResponse($result->toArray());
    }
}
