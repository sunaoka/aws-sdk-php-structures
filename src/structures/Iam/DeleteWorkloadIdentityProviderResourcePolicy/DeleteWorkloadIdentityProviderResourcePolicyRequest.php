<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityProviderResourcePolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 */
class DeleteWorkloadIdentityProviderResourcePolicyRequest extends Request
{
    /**
     * @param array{WorkloadIdentityProviderArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
