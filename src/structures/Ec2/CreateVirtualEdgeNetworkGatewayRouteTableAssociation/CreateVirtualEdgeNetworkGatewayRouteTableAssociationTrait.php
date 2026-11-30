<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRouteTableAssociation;

trait CreateVirtualEdgeNetworkGatewayRouteTableAssociationTrait
{
    /**
     * @param CreateVirtualEdgeNetworkGatewayRouteTableAssociationRequest $args
     * @return CreateVirtualEdgeNetworkGatewayRouteTableAssociationResponse
     */
    public function createVirtualEdgeNetworkGatewayRouteTableAssociation(CreateVirtualEdgeNetworkGatewayRouteTableAssociationRequest $args)
    {
        $result = parent::createVirtualEdgeNetworkGatewayRouteTableAssociation($args->toArray());
        return new CreateVirtualEdgeNetworkGatewayRouteTableAssociationResponse($result->toArray());
    }
}
