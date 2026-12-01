<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListIntegrationConfigurations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $IntegrationName
 * @property string $IntegrationArn
 * @property string $IntegrationTypeId
 * @property ResourceConfiguration|null $ResourceConfiguration
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property list<IntegrationEnvironmentVariable> $EnvironmentVariables
 */
class IntegrationConfigurationSummary extends Shape
{
    /**
     * @param array{
     *     IntegrationName: string,
     *     IntegrationArn: string,
     *     IntegrationTypeId: string,
     *     ResourceConfiguration?: ResourceConfiguration|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null,
     *     EnvironmentVariables: list<IntegrationEnvironmentVariable>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
