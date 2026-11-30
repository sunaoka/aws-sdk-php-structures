<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetActivationCredentials;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $Image
 * @property string|null $AwsOvaImageRootCertificateDownloadUrl
 * @property \Aws\Api\DateTimeResult $ActivationTokenExpiresAt
 * @property string $ActivationToken
 */
class GetActivationCredentialsResponse extends Response
{
}
