<?php

namespace Sunaoka\Aws\Structures\CloudWatchLogs\DescribeSubscriptionFilters\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $secretArn
 */
class BearerTokenAuthentication extends Shape
{
    /**
     * @param array{secretArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
