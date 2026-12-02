<?php

namespace Sunaoka\Aws\Structures\Context\ListCurationProposals;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property 'PENDING_REVIEW'|'APPROVED'|'REJECTED'|'SUPERSEDED'|'FAILED'|'PUBLISHING'|'ARCHIVED' $status
 * @property 'ACL_RESTRICTED'|'NO_ACL'|null $accessControl
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListCurationProposalsRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     status: 'PENDING_REVIEW'|'APPROVED'|'REJECTED'|'SUPERSEDED'|'FAILED'|'PUBLISHING'|'ARCHIVED',
     *     accessControl?: 'ACL_RESTRICTED'|'NO_ACL'|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
