<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGatewayAllowedAdvertisement;

trait DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementTrait
{
    /**
     * @param DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementRequest $args
     * @return DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementResponse
     */
    public function deleteVirtualEdgeNetworkGatewayAllowedAdvertisement(DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementRequest $args)
    {
        $result = parent::deleteVirtualEdgeNetworkGatewayAllowedAdvertisement($args->toArray());
        return new DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementResponse($result->toArray());
    }
}
