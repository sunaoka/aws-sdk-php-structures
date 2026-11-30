<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTableRib;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $VirtualEdgeNetworkGatewayRouteTableId
 * @property bool|null $DryRun
 * @property list<Shapes\Filter>|null $Filters
 * @property int<5, 1000>|null $MaxResults
 * @property string|null $NextToken
 */
class DescribeVirtualEdgeNetworkGatewayRouteTableRibRequest extends Request
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayRouteTableId: string,
     *     DryRun?: bool|null,
     *     Filters?: list<Shapes\Filter>|null,
     *     MaxResults?: int<5, 1000>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
