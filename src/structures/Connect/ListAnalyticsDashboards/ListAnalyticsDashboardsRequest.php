<?php

namespace Sunaoka\Aws\Structures\Connect\ListAnalyticsDashboards;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property 'CUSTOMER_MANAGED'|'AWS_MANAGED'|null $Type
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListAnalyticsDashboardsRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     Type?: 'CUSTOMER_MANAGED'|'AWS_MANAGED'|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
