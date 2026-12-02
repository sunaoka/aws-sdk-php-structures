<?php

namespace Sunaoka\Aws\Structures\Iam\PutWorkloadIdentityTemplateAttestationPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityTemplateArn
 * @property string $AttestationPolicy
 */
class PutWorkloadIdentityTemplateAttestationPolicyRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityTemplateArn: string,
     *     AttestationPolicy: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
