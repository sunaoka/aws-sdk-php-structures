<?php

namespace Sunaoka\Aws\Structures\Iam\PutWorkloadIdentityProviderResourcePolicy;

trait PutWorkloadIdentityProviderResourcePolicyTrait
{
    /**
     * @param PutWorkloadIdentityProviderResourcePolicyRequest $args
     * @return PutWorkloadIdentityProviderResourcePolicyResponse
     */
    public function putWorkloadIdentityProviderResourcePolicy(PutWorkloadIdentityProviderResourcePolicyRequest $args)
    {
        $result = parent::putWorkloadIdentityProviderResourcePolicy($args->toArray());
        return new PutWorkloadIdentityProviderResourcePolicyResponse($result->toArray());
    }
}
