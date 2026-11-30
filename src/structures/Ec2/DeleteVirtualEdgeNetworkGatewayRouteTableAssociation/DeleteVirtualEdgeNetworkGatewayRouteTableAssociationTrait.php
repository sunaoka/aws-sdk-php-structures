<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGatewayRouteTableAssociation;

trait DeleteVirtualEdgeNetworkGatewayRouteTableAssociationTrait
{
    /**
     * @param DeleteVirtualEdgeNetworkGatewayRouteTableAssociationRequest $args
     * @return DeleteVirtualEdgeNetworkGatewayRouteTableAssociationResponse
     */
    public function deleteVirtualEdgeNetworkGatewayRouteTableAssociation(DeleteVirtualEdgeNetworkGatewayRouteTableAssociationRequest $args)
    {
        $result = parent::deleteVirtualEdgeNetworkGatewayRouteTableAssociation($args->toArray());
        return new DeleteVirtualEdgeNetworkGatewayRouteTableAssociationResponse($result->toArray());
    }
}
