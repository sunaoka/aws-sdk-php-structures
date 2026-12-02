<?php

namespace Sunaoka\Aws\Structures\Assurance\ListOutboundInvitations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED'|null $status
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListOutboundInvitationsRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     status?: 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED'|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
