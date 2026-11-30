<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\StartOAuthSession;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $authorizationUrl
 * @property string|null $sessionUri
 * @property 'IN_PROGRESS'|'COMPLETED'|'FAILED'|null $sessionStatus
 * @property string|null $accessToken
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 */
class StartOAuthSessionResponse extends Response
{
}
