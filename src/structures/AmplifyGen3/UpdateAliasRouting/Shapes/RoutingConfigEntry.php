<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAliasRouting\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DeploymentId
 * @property int<0, 100> $Weight
 */
class RoutingConfigEntry extends Shape
{
    /**
     * @param array{
     *     DeploymentId: string,
     *     Weight: int<0, 100>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
