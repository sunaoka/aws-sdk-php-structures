<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviderTags;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property string|null $Marker
 * @property int<1, 1000>|null $MaxItems
 */
class ListWorkloadIdentityProviderTagsRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     Marker?: string|null,
     *     MaxItems?: int<1, 1000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
