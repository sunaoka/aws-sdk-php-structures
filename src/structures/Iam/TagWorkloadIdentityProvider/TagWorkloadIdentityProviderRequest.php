<?php

namespace Sunaoka\Aws\Structures\Iam\TagWorkloadIdentityProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property list<Shapes\Tag> $Tags
 */
class TagWorkloadIdentityProviderRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     Tags: list<Shapes\Tag>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
