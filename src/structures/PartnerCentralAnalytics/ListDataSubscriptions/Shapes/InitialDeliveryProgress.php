<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\ListDataSubscriptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max>|null $daysDelivered
 * @property int<0, max>|null $daysTotal
 */
class InitialDeliveryProgress extends Shape
{
    /**
     * @param array{
     *     daysDelivered?: int<0, max>|null,
     *     daysTotal?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
