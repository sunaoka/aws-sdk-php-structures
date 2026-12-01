<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AliasName
 * @property string $AliasArn
 * @property 'ENVIRONMENT'|'BRANCH'|'PULL_REQUEST' $Type
 * @property string|null $Url
 * @property list<RoutingConfigEntry>|null $RoutingConfig
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class AliasSummary extends Shape
{
    /**
     * @param array{
     *     AliasName: string,
     *     AliasArn: string,
     *     Type: 'ENVIRONMENT'|'BRANCH'|'PULL_REQUEST',
     *     Url?: string|null,
     *     RoutingConfig?: list<RoutingConfigEntry>|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
