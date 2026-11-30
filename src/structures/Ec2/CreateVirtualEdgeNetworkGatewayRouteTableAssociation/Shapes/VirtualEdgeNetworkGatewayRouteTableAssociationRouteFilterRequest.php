<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRouteTableAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $MaxPrefixLength
 */
class VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilterRequest extends Shape
{
    /**
     * @param array{MaxPrefixLength?: int|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
