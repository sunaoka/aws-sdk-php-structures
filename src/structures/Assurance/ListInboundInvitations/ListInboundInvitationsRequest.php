<?php

namespace Sunaoka\Aws\Structures\Assurance\ListInboundInvitations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED'|null $status
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListInboundInvitationsRequest extends Request
{
    /**
     * @param array{
     *     status?: 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED'|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
