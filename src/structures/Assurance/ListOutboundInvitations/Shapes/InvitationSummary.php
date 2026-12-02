<?php

namespace Sunaoka\Aws\Structures\Assurance\ListOutboundInvitations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $inviteeAccountId
 * @property 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED' $status
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 */
class InvitationSummary extends Shape
{
    /**
     * @param array{
     *     inviteeAccountId: string,
     *     status: 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED',
     *     expiresAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
