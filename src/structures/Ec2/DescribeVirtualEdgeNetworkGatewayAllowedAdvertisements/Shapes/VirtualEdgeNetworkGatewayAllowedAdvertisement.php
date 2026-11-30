<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayAllowedAdvertisements\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $VirtualEdgeNetworkGatewayId
 * @property string|null $IpamPoolId
 * @property string|null $Ipv4CidrBlock
 * @property string|null $Ipv6CidrBlock
 * @property string|null $OwnerId
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<'internet'|'aws-global-network'>|null $Types
 */
class VirtualEdgeNetworkGatewayAllowedAdvertisement extends Shape
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayId?: string|null,
     *     IpamPoolId?: string|null,
     *     Ipv4CidrBlock?: string|null,
     *     Ipv6CidrBlock?: string|null,
     *     OwnerId?: string|null,
     *     State?: 'create-in-progress'|'create-complete'|'create-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null,
     *     StateReason?: string|null,
     *     Types?: list<'internet'|'aws-global-network'>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
