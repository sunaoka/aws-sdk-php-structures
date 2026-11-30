<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $VirtualEdgeNetworkGatewayRouteTableAssociationId
 * @property string|null $VirtualEdgeNetworkGatewayRouteTableAssociationArn
 * @property string|null $VirtualEdgeNetworkGatewayRouteTableId
 * @property string|null $SecondarySubnetId
 * @property string|null $OwnerId
 * @property string|null $AvailabilityZoneId
 * @property string|null $AvailabilityZone
 * @property VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptions|null $BgpOptions
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'update-in-progress'|'update-complete'|'update-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<Tag>|null $Tags
 */
class VirtualEdgeNetworkGatewayRouteTableAssociation extends Shape
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayRouteTableAssociationId?: string|null,
     *     VirtualEdgeNetworkGatewayRouteTableAssociationArn?: string|null,
     *     VirtualEdgeNetworkGatewayRouteTableId?: string|null,
     *     SecondarySubnetId?: string|null,
     *     OwnerId?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     AvailabilityZone?: string|null,
     *     BgpOptions?: VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptions|null,
     *     State?: 'create-in-progress'|'create-complete'|'create-failed'|'update-in-progress'|'update-complete'|'update-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null,
     *     StateReason?: string|null,
     *     Tags?: list<Tag>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
