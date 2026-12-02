<?php

namespace Sunaoka\Aws\Structures\Iam\PutWorkloadIdentityTemplateAttestationPolicy;

trait PutWorkloadIdentityTemplateAttestationPolicyTrait
{
    /**
     * @param PutWorkloadIdentityTemplateAttestationPolicyRequest $args
     * @return PutWorkloadIdentityTemplateAttestationPolicyResponse
     */
    public function putWorkloadIdentityTemplateAttestationPolicy(PutWorkloadIdentityTemplateAttestationPolicyRequest $args)
    {
        $result = parent::putWorkloadIdentityTemplateAttestationPolicy($args->toArray());
        return new PutWorkloadIdentityTemplateAttestationPolicyResponse($result->toArray());
    }
}
