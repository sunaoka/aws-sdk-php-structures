<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityTemplateAttestationPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityTemplateArn
 */
class GetWorkloadIdentityTemplateAttestationPolicyRequest extends Request
{
    /**
     * @param array{WorkloadIdentityTemplateArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
