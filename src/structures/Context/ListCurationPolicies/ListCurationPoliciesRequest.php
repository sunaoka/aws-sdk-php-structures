<?php

namespace Sunaoka\Aws\Structures\Context\ListCurationPolicies;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $agentContextId
 * @property 'DRAFT'|'ACTIVE'|null $status
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListCurationPoliciesRequest extends Request
{
    /**
     * @param array{
     *     agentContextId?: string|null,
     *     status?: 'DRAFT'|'ACTIVE'|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
