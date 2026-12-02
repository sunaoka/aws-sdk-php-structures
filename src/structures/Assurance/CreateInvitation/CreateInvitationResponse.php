<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateInvitation;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'PENDING'|'ACTIVE'|'REJECTED'|'REVOKED'|'EXPIRED' $status
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 */
class CreateInvitationResponse extends Response
{
}
