<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGateway;

trait DeleteVirtualEdgeNetworkGatewayTrait
{
    /**
     * @param DeleteVirtualEdgeNetworkGatewayRequest $args
     * @return DeleteVirtualEdgeNetworkGatewayResponse
     */
    public function deleteVirtualEdgeNetworkGateway(DeleteVirtualEdgeNetworkGatewayRequest $args)
    {
        $result = parent::deleteVirtualEdgeNetworkGateway($args->toArray());
        return new DeleteVirtualEdgeNetworkGatewayResponse($result->toArray());
    }
}
