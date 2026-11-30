<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRouteTable;

trait CreateVirtualEdgeNetworkGatewayRouteTableTrait
{
    /**
     * @param CreateVirtualEdgeNetworkGatewayRouteTableRequest $args
     * @return CreateVirtualEdgeNetworkGatewayRouteTableResponse
     */
    public function createVirtualEdgeNetworkGatewayRouteTable(CreateVirtualEdgeNetworkGatewayRouteTableRequest $args)
    {
        $result = parent::createVirtualEdgeNetworkGatewayRouteTable($args->toArray());
        return new CreateVirtualEdgeNetworkGatewayRouteTableResponse($result->toArray());
    }
}
