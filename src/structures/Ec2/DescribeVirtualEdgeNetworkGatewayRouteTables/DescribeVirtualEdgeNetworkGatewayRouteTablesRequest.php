<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVirtualEdgeNetworkGatewayRouteTables;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string>|null $VirtualEdgeNetworkGatewayRouteTableIds
 * @property bool|null $DryRun
 * @property list<Shapes\Filter>|null $Filters
 * @property int<5, 1000>|null $MaxResults
 * @property string|null $NextToken
 */
class DescribeVirtualEdgeNetworkGatewayRouteTablesRequest extends Request
{
    /**
     * @param array{
     *     VirtualEdgeNetworkGatewayRouteTableIds?: list<string>|null,
     *     DryRun?: bool|null,
     *     Filters?: list<Shapes\Filter>|null,
     *     MaxResults?: int<5, 1000>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
