<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityProviderDeletionStatus;

trait GetWorkloadIdentityProviderDeletionStatusTrait
{
    /**
     * @param GetWorkloadIdentityProviderDeletionStatusRequest $args
     * @return GetWorkloadIdentityProviderDeletionStatusResponse
     */
    public function getWorkloadIdentityProviderDeletionStatus(GetWorkloadIdentityProviderDeletionStatusRequest $args)
    {
        $result = parent::getWorkloadIdentityProviderDeletionStatus($args->toArray());
        return new GetWorkloadIdentityProviderDeletionStatusResponse($result->toArray());
    }
}
