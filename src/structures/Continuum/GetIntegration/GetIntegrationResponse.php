<?php

namespace Sunaoka\Aws\Structures\Continuum\GetIntegration;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $integrationId
 * @property string $integrationArn
 * @property string $name
 * @property 'GITHUB'|'GITLAB'|'S3' $integrationType
 * @property Shapes\ProviderDetails $providerDetails
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string|null $kmsKeyId
 * @property array<string, string>|null $tags
 */
class GetIntegrationResponse extends Response
{
}
