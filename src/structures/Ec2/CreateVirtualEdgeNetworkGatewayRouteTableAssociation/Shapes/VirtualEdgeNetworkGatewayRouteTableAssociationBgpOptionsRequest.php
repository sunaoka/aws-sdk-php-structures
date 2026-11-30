<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRouteTableAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $RoutePropagationEnabled
 * @property VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilterRequest|null $RouteFilter
 */
class VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest extends Shape
{
    /**
     * @param array{
     *     RoutePropagationEnabled?: bool|null,
     *     RouteFilter?: VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilterRequest|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
