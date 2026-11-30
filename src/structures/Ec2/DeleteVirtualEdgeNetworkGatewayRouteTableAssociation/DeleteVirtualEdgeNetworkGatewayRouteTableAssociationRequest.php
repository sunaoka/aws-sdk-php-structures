<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteVirtualEdgeNetworkGatewayRouteTableAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $VirtualEdgeNetworkGatewayRouteTableAssociationId
 * @property bool|null $DryRun
 */
class DeleteVirtualEdgeNetworkGatewayRouteTableAssociationRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     VirtualEdgeNetworkGatewayRouteTableAssociationId: string,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
