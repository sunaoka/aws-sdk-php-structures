<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AUTO_ROUTE_TO_LATEST'|'MANUAL'|null $RoutingMode
 */
class EnvironmentAliasConfig extends Shape
{
    /**
     * @param array{RoutingMode?: 'AUTO_ROUTE_TO_LATEST'|'MANUAL'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
