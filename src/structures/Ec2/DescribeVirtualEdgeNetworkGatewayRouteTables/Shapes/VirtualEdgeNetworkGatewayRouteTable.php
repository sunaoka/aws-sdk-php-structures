<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTables\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $VirtualEdgeNetworkGatewayRouteTableId
 * @property string|null $VirtualEdgeNetworkGatewayRouteTableArn
 * @property string|null $VirtualEdgeNetworkGatewayId
 * @property string|null $OwnerId
 * @property 'ipv4'|'ipv6'|null $AddressType
 * @property string|null $AvailabilityZoneId
 * @property string|null $AvailabilityZone
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'update-in-progress'|'update-complete'|'update-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<Tag>|null $Tags
 */
class VirtualEdgeNetworkGatewayRouteTable extends Shape
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayRouteTableId?: string|null,
     *     VirtualEdgeNetworkGatewayRouteTableArn?: string|null,
     *     VirtualEdgeNetworkGatewayId?: string|null,
     *     OwnerId?: string|null,
     *     AddressType?: 'ipv4'|'ipv6'|null,
     *     AvailabilityZoneId?: string|null,
     *     AvailabilityZone?: string|null,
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
