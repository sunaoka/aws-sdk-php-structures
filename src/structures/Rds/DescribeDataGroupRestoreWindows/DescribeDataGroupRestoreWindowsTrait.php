<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDataGroupRestoreWindows;

trait DescribeDataGroupRestoreWindowsTrait
{
    /**
     * @param DescribeDataGroupRestoreWindowsRequest $args
     * @return DescribeDataGroupRestoreWindowsResponse
     */
    public function describeDataGroupRestoreWindows(DescribeDataGroupRestoreWindowsRequest $args)
    {
        $result = parent::describeDataGroupRestoreWindows($args->toArray());
        return new DescribeDataGroupRestoreWindowsResponse($result->toArray());
    }
}
