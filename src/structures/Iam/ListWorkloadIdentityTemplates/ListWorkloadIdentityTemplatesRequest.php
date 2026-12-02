<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityTemplates;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property 'ACCOUNT'|'ORGANIZATION'|null $ResourceScope
 * @property string|null $Marker
 * @property int<1, 1000>|null $MaxItems
 * @property string|null $Filter
 */
class ListWorkloadIdentityTemplatesRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     ResourceScope?: 'ACCOUNT'|'ORGANIZATION'|null,
     *     Marker?: string|null,
     *     MaxItems?: int<1, 1000>|null,
     *     Filter?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
