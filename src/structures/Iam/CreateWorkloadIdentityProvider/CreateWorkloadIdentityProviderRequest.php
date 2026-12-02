<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ProviderName
 * @property string|null $Description
 * @property 'NONE'|'SPIFFE' $Scheme
 * @property string|null $WorkloadIdentityDomain
 * @property 'ACCOUNT'|'ORGANIZATION'|null $ResourceScope
 * @property list<Shapes\Tag>|null $Tags
 */
class CreateWorkloadIdentityProviderRequest extends Request
{
    /**
     * @param array{
     *     ProviderName: string,
     *     Description?: string|null,
     *     Scheme: 'NONE'|'SPIFFE',
     *     WorkloadIdentityDomain?: string|null,
     *     ResourceScope?: 'ACCOUNT'|'ORGANIZATION'|null,
     *     Tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
