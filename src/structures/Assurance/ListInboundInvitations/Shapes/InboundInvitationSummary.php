<?php

namespace Sunaoka\Aws\Structures\Assurance\ListInboundInvitations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $environmentArn
 * @property 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED' $status
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 */
class InboundInvitationSummary extends Shape
{
    /**
     * @param array{
     *     environmentArn: string,
     *     status: 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED',
     *     expiresAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
