<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $RoutePropagationEnabled
 * @property VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilter|null $RouteFilter
 */
class VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptions extends Shape
{
    /**
     * @param array{
     *     RoutePropagationEnabled?: bool|null,
     *     RouteFilter?: VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilter|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
