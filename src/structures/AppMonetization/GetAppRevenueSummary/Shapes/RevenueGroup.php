<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppRevenueSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $key
 * @property int<0, max>|null $users
 * @property string $subscriptionRevenue
 * @property string $usageRevenue
 * @property string $totalRevenue
 */
class RevenueGroup extends Shape
{
    /**
     * @param array{
     *     key: string,
     *     users?: int<0, max>|null,
     *     subscriptionRevenue: string,
     *     usageRevenue: string,
     *     totalRevenue: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
