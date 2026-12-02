<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityTemplateAttestationPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityTemplateArn
 */
class DeleteWorkloadIdentityTemplateAttestationPolicyRequest extends Request
{
    /**
     * @param array{WorkloadIdentityTemplateArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
