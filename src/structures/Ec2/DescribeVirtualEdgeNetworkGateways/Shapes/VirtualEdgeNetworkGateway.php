<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGateways\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $VirtualEdgeNetworkGatewayId
 * @property string|null $VirtualEdgeNetworkGatewayArn
 * @property string|null $OwnerId
 * @property string|null $SecondaryNetworkId
 * @property string|null $AvailabilityZoneId
 * @property string|null $AvailabilityZone
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'update-in-progress'|'update-complete'|'update-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<Tag>|null $Tags
 */
class VirtualEdgeNetworkGateway extends Shape
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayId?: string|null,
     *     VirtualEdgeNetworkGatewayArn?: string|null,
     *     OwnerId?: string|null,
     *     SecondaryNetworkId?: string|null,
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
