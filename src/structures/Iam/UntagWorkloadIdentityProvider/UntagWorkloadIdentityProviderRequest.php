<?php

namespace Sunaoka\Aws\Structures\Iam\UntagWorkloadIdentityProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property list<string> $TagKeys
 */
class UntagWorkloadIdentityProviderRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     TagKeys: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
