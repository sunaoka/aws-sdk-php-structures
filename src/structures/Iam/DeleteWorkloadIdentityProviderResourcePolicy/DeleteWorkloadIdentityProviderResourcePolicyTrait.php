<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityProviderResourcePolicy;

trait DeleteWorkloadIdentityProviderResourcePolicyTrait
{
    /**
     * @param DeleteWorkloadIdentityProviderResourcePolicyRequest $args
     * @return DeleteWorkloadIdentityProviderResourcePolicyResponse
     */
    public function deleteWorkloadIdentityProviderResourcePolicy(DeleteWorkloadIdentityProviderResourcePolicyRequest $args)
    {
        $result = parent::deleteWorkloadIdentityProviderResourcePolicy($args->toArray());
        return new DeleteWorkloadIdentityProviderResourcePolicyResponse($result->toArray());
    }
}
