<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkRouteServerPeers\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $Duration
 * @property int|null $Multiplier
 */
class VirtualEdgeNetworkRouteServerPeerBfdConfiguration extends Shape
{
    /**
     * @param array{
     *     Duration?: int|null,
     *     Multiplier?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
