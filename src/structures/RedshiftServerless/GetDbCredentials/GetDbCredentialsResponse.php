<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\GetDbCredentials;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $dbUser
 * @property string|null $dbPassword
 * @property \Aws\Api\DateTimeResult|null $expiration
 * @property \Aws\Api\DateTimeResult|null $nextRefreshTime
 */
class GetDbCredentialsResponse extends Response
{
}
