<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetIntegrationConfiguration;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $IntegrationName
 * @property string $IntegrationArn
 * @property string $IntegrationTypeId
 * @property Shapes\ResourceConfiguration|null $ResourceConfiguration
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property list<Shapes\IntegrationEnvironmentVariable> $EnvironmentVariables
 */
class GetIntegrationConfigurationResponse extends Response
{
}
