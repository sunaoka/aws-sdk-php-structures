<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGatewayRouteTable;

trait DeleteVirtualEdgeNetworkGatewayRouteTableTrait
{
    /**
     * @param DeleteVirtualEdgeNetworkGatewayRouteTableRequest $args
     * @return DeleteVirtualEdgeNetworkGatewayRouteTableResponse
     */
    public function deleteVirtualEdgeNetworkGatewayRouteTable(DeleteVirtualEdgeNetworkGatewayRouteTableRequest $args)
    {
        $result = parent::deleteVirtualEdgeNetworkGatewayRouteTable($args->toArray());
        return new DeleteVirtualEdgeNetworkGatewayRouteTableResponse($result->toArray());
    }
}
