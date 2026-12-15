<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateEnvironment;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $environmentId
 * @property string $environmentArn
 * @property 'ACTIVE' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property array<string, string>|null $tags
 */
class CreateEnvironmentResponse extends Response
{
}
