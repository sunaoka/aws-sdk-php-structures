<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 */
class DeleteWorkloadIdentityProviderRequest extends Request
{
    /**
     * @param array{WorkloadIdentityProviderArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
