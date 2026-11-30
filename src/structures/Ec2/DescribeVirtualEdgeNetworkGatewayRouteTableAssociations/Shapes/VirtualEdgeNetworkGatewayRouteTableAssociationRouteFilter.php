<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $MaxPrefixLength
 */
class VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilter extends Shape
{
    /**
     * @param array{MaxPrefixLength?: int|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
