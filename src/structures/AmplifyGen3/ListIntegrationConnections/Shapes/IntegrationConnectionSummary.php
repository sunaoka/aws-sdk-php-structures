<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListIntegrationConnections\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ConnectionId
 * @property string $IntegrationName
 * @property string $IntegrationArn
 * @property string $EnvironmentArn
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class IntegrationConnectionSummary extends Shape
{
    /**
     * @param array{
     *     ConnectionId: string,
     *     IntegrationName: string,
     *     IntegrationArn: string,
     *     EnvironmentArn: string,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
