<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityTemplateAttestationPolicy;

trait DeleteWorkloadIdentityTemplateAttestationPolicyTrait
{
    /**
     * @param DeleteWorkloadIdentityTemplateAttestationPolicyRequest $args
     * @return DeleteWorkloadIdentityTemplateAttestationPolicyResponse
     */
    public function deleteWorkloadIdentityTemplateAttestationPolicy(DeleteWorkloadIdentityTemplateAttestationPolicyRequest $args)
    {
        $result = parent::deleteWorkloadIdentityTemplateAttestationPolicy($args->toArray());
        return new DeleteWorkloadIdentityTemplateAttestationPolicyResponse($result->toArray());
    }
}
