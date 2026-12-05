<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\ListDataSubscriptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $dataSubscriptionIdentifier
 * @property string $datasetName
 * @property 'ACTIVE'|'INITIAL_DELIVERY'|'DELAYED'|'ACTION_NEEDED'|'CANCELLED'|null $deliveryState
 * @property \Aws\Api\DateTimeResult|null $deliveredThrough
 * @property \Aws\Api\DateTimeResult|null $lastDeliveryTime
 * @property string|null $deliveryStateMessage
 * @property InitialDeliveryProgress|null $initialDeliveryProgress
 */
class DataSubscriptionSummary extends Shape
{
    /**
     * @param array{
     *     dataSubscriptionIdentifier: string,
     *     datasetName: string,
     *     deliveryState?: 'ACTIVE'|'INITIAL_DELIVERY'|'DELAYED'|'ACTION_NEEDED'|'CANCELLED'|null,
     *     deliveredThrough?: \Aws\Api\DateTimeResult|null,
     *     lastDeliveryTime?: \Aws\Api\DateTimeResult|null,
     *     deliveryStateMessage?: string|null,
     *     initialDeliveryProgress?: InitialDeliveryProgress|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
