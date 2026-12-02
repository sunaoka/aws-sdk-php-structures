<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviders;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'ACCOUNT'|'ORGANIZATION'|null $ResourceScope
 * @property string|null $Marker
 * @property int<1, 1000>|null $MaxItems
 */
class ListWorkloadIdentityProvidersRequest extends Request
{
    /**
     * @param array{
     *     ResourceScope?: 'ACCOUNT'|'ORGANIZATION'|null,
     *     Marker?: string|null,
     *     MaxItems?: int<1, 1000>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
