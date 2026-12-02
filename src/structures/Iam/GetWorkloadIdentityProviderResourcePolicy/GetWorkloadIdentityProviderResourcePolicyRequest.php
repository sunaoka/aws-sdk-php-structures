<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityProviderResourcePolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 */
class GetWorkloadIdentityProviderResourcePolicyRequest extends Request
{
    /**
     * @param array{WorkloadIdentityProviderArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
