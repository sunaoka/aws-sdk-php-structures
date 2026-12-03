<?php

namespace Sunaoka\Aws\Structures\Rds\RestoreDBClusterGroupToPointInTime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $VpcSubnetIds
 * @property list<string>|null $VpcSecurityGroupIds
 * @property 'IPV4'|'IPV6'|'DUAL'|null $NetworkType
 * @property 'available'|'modifying'|'incompatible-network'|'insufficient-resource-limits'|'creating'|'deleting'|null $Status
 * @property string|null $Endpoint
 * @property string|null $ReaderEndpoint
 * @property int|null $Port
 * @property string|null $VpcId
 * @property array<string, string>|null $Parameters
 */
class RoutingEndpointConfigurationInfo extends Shape
{
    /**
     * @param array{
     *     VpcSubnetIds?: list<string>|null,
     *     VpcSecurityGroupIds?: list<string>|null,
     *     NetworkType?: 'IPV4'|'IPV6'|'DUAL'|null,
     *     Status?: 'available'|'modifying'|'incompatible-network'|'insufficient-resource-limits'|'creating'|'deleting'|null,
     *     Endpoint?: string|null,
     *     ReaderEndpoint?: string|null,
     *     Port?: int|null,
     *     VpcId?: string|null,
     *     Parameters?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
