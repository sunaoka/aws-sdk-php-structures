<?php

namespace Sunaoka\Aws\Structures\CloudWatchLogs\DescribeSubscriptionFilters\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $headerName
 * @property string $secretArn
 */
class ApiKeyAuthentication extends Shape
{
    /**
     * @param array{
     *     headerName: string,
     *     secretArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
