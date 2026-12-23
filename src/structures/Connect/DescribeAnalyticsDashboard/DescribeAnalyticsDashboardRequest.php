<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeAnalyticsDashboard;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string $DashboardId
 */
class DescribeAnalyticsDashboardRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     DashboardId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
