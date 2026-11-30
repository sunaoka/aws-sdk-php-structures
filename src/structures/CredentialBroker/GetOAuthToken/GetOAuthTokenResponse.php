<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\GetOAuthToken;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $accessToken
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 * @property 'IN_PROGRESS'|'COMPLETED'|'FAILED'|null $sessionStatus
 */
class GetOAuthTokenResponse extends Response
{
}
