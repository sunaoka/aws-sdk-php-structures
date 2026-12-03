<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupToPointInTime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $VpcSubnetIds
 * @property list<string>|null $VpcSecurityGroupIds
 * @property 'IPV4'|'IPV6'|'DUAL'|null $NetworkType
 * @property array<string, string>|null $Parameters
 */
class RoutingEndpointConfiguration extends Shape
{
    /**
     * @param array{
     *     VpcSubnetIds?: list<string>|null,
     *     VpcSecurityGroupIds?: list<string>|null,
     *     NetworkType?: 'IPV4'|'IPV6'|'DUAL'|null,
     *     Parameters?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
