<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRoutes;

trait CreateVirtualEdgeNetworkGatewayRoutesTrait
{
    /**
     * @param CreateVirtualEdgeNetworkGatewayRoutesRequest $args
     * @return CreateVirtualEdgeNetworkGatewayRoutesResponse
     */
    public function createVirtualEdgeNetworkGatewayRoutes(CreateVirtualEdgeNetworkGatewayRoutesRequest $args)
    {
        $result = parent::createVirtualEdgeNetworkGatewayRoutes($args->toArray());
        return new CreateVirtualEdgeNetworkGatewayRoutesResponse($result->toArray());
    }
}
