<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgentEnforcedPolicies;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'SELF'|'AMAZON'|null $Owner
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListAgentEnforcedPoliciesRequest extends Request
{
    /**
     * @param array{
     *     Owner?: 'SELF'|'AMAZON'|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
