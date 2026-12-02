<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 */
class GetWorkloadIdentityProviderRequest extends Request
{
    /**
     * @param array{WorkloadIdentityProviderArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
