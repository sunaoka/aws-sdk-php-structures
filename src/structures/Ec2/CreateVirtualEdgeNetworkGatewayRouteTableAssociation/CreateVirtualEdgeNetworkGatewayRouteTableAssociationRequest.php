<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVirtualEdgeNetworkGatewayRouteTableAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest|null $BgpOptions
 * @property string|null $ClientToken
 * @property string $VirtualEdgeNetworkGatewayRouteTableId
 * @property bool|null $DryRun
 * @property string $SecondarySubnetId
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 */
class CreateVirtualEdgeNetworkGatewayRouteTableAssociationRequest extends Request
{
    /**
     * @param array{
     *     BgpOptions?: Shapes\VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest|null,
     *     ClientToken?: string|null,
     *     VirtualEdgeNetworkGatewayRouteTableId: string,
     *     DryRun?: bool|null,
     *     SecondarySubnetId: string,
     *     TagSpecifications?: list<Shapes\TagSpecification>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
