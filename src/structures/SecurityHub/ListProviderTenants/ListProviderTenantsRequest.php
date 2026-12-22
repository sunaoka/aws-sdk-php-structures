<?php

namespace Sunaoka\Aws\Structures\SecurityHub\ListProviderTenants;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ProductId
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListProviderTenantsRequest extends Request
{
    /**
     * @param array{
     *     ProductId?: string|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
