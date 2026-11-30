<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListWorkspaceEnforcedPolicies;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'SELF'|'AMAZON'|null $Owner
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListWorkspaceEnforcedPoliciesRequest extends Request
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
