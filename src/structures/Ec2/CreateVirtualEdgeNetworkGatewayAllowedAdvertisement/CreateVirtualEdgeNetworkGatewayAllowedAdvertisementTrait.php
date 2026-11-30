<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayAllowedAdvertisement;

trait CreateVirtualEdgeNetworkGatewayAllowedAdvertisementTrait
{
    /**
     * @param CreateVirtualEdgeNetworkGatewayAllowedAdvertisementRequest $args
     * @return CreateVirtualEdgeNetworkGatewayAllowedAdvertisementResponse
     */
    public function createVirtualEdgeNetworkGatewayAllowedAdvertisement(CreateVirtualEdgeNetworkGatewayAllowedAdvertisementRequest $args)
    {
        $result = parent::createVirtualEdgeNetworkGatewayAllowedAdvertisement($args->toArray());
        return new CreateVirtualEdgeNetworkGatewayAllowedAdvertisementResponse($result->toArray());
    }
}
