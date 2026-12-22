<?php

namespace Sunaoka\Aws\Structures\SecurityHub\ListProviderDeployments;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $TenantId
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListProviderDeploymentsRequest extends Request
{
    /**
     * @param array{
     *     TenantId?: string|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
