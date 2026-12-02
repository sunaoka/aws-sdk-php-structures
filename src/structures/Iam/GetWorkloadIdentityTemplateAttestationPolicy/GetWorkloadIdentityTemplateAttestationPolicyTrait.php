<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityTemplateAttestationPolicy;

trait GetWorkloadIdentityTemplateAttestationPolicyTrait
{
    /**
     * @param GetWorkloadIdentityTemplateAttestationPolicyRequest $args
     * @return GetWorkloadIdentityTemplateAttestationPolicyResponse
     */
    public function getWorkloadIdentityTemplateAttestationPolicy(GetWorkloadIdentityTemplateAttestationPolicyRequest $args)
    {
        $result = parent::getWorkloadIdentityTemplateAttestationPolicy($args->toArray());
        return new GetWorkloadIdentityTemplateAttestationPolicyResponse($result->toArray());
    }
}
