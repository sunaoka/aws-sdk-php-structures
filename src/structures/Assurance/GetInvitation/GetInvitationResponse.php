<?php

namespace Sunaoka\Aws\Structures\Assurance\GetInvitation;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $environmentArn
 * @property string $inviteeAccountId
 * @property 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED' $status
 * @property string|null $roleArn
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class GetInvitationResponse extends Response
{
}
