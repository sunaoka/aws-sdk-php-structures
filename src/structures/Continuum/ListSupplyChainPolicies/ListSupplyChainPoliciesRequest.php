<?php

namespace Sunaoka\Aws\Structures\Continuum\ListSupplyChainPolicies;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'CUSTOMER_MANAGED'|'SERVICE_MANAGED'|null $policyType
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListSupplyChainPoliciesRequest extends Request
{
    /**
     * @param array{
     *     policyType?: 'CUSTOMER_MANAGED'|'SERVICE_MANAGED'|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
