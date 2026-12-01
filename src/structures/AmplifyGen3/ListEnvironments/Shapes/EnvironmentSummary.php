<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $EnvironmentArn
 * @property 'PRODUCTION'|'PREVIEW'|'CUSTOM' $Type
 * @property EnvironmentSourceConfig|null $SourceConfig
 * @property list<WafLogConfig>|null $WafLogConfigs
 * @property EnvironmentWebConfigSummary|null $Web
 * @property EnvironmentBackendSummary|null $Backend
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class EnvironmentSummary extends Shape
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     EnvironmentArn: string,
     *     Type: 'PRODUCTION'|'PREVIEW'|'CUSTOM',
     *     SourceConfig?: EnvironmentSourceConfig|null,
     *     WafLogConfigs?: list<WafLogConfig>|null,
     *     Web?: EnvironmentWebConfigSummary|null,
     *     Backend?: EnvironmentBackendSummary|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
