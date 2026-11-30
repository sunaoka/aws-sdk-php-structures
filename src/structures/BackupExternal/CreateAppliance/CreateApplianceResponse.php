<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateAppliance;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ApplianceArn
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property string|null $Image
 * @property string|null $AwsOvaImageRootCertificateDownloadUrl
 * @property string $ActivationToken
 * @property \Aws\Api\DateTimeResult $ActivationTokenExpiresAt
 */
class CreateApplianceResponse extends Response
{
}
