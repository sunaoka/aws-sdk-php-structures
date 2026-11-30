<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGateway;

trait CreateVirtualEdgeNetworkGatewayTrait
{
    /**
     * @param CreateVirtualEdgeNetworkGatewayRequest $args
     * @return CreateVirtualEdgeNetworkGatewayResponse
     */
    public function createVirtualEdgeNetworkGateway(CreateVirtualEdgeNetworkGatewayRequest $args)
    {
        $result = parent::createVirtualEdgeNetworkGateway($args->toArray());
        return new CreateVirtualEdgeNetworkGatewayResponse($result->toArray());
    }
}
