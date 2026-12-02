<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateIntegration;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $integrationId
 * @property string $integrationArn
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property string|null $kmsKeyId
 * @property array<string, string>|null $tags
 */
class CreateIntegrationResponse extends Response
{
}
