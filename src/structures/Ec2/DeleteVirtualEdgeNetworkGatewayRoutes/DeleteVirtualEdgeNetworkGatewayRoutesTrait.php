<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGatewayRoutes;

trait DeleteVirtualEdgeNetworkGatewayRoutesTrait
{
    /**
     * @param DeleteVirtualEdgeNetworkGatewayRoutesRequest $args
     * @return DeleteVirtualEdgeNetworkGatewayRoutesResponse
     */
    public function deleteVirtualEdgeNetworkGatewayRoutes(DeleteVirtualEdgeNetworkGatewayRoutesRequest $args)
    {
        $result = parent::deleteVirtualEdgeNetworkGatewayRoutes($args->toArray());
        return new DeleteVirtualEdgeNetworkGatewayRoutesResponse($result->toArray());
    }
}
