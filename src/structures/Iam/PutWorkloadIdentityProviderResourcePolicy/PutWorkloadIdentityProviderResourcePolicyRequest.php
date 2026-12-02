<?php

namespace Sunaoka\Aws\Structures\Iam\PutWorkloadIdentityProviderResourcePolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property string $PolicyDocument
 */
class PutWorkloadIdentityProviderResourcePolicyRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     PolicyDocument: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
