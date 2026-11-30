<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRoutes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $VirtualEdgeNetworkGatewayRouteTableId
 * @property bool|null $DryRun
 * @property list<Shapes\VirtualEdgeNetworkGatewayRouteRequest> $Routes
 */
class CreateVirtualEdgeNetworkGatewayRoutesRequest extends Request
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayRouteTableId: string,
     *     DryRun?: bool|null,
     *     Routes: list<Shapes\VirtualEdgeNetworkGatewayRouteRequest>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
