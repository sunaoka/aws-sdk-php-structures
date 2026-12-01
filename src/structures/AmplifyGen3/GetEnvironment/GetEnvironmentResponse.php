<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetEnvironment;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $EnvironmentArn
 * @property 'PRODUCTION'|'PREVIEW'|'CUSTOM' $Type
 * @property string $EnvironmentRoleArn
 * @property 'SCOPED'|'FULL'|null $EnvironmentRolePermissionMode
 * @property Shapes\EnvironmentSourceConfig|null $SourceConfig
 * @property list<Shapes\WafLogConfig>|null $WafLogConfigs
 * @property Shapes\GradualRolloutConfig|null $GradualRolloutConfig
 * @property Shapes\EnvironmentWebConfig|null $Web
 * @property Shapes\EnvironmentBackend|null $Backend
 * @property Shapes\EnvironmentNetworkConfig|null $NetworkConfig
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class GetEnvironmentResponse extends Response
{
}
