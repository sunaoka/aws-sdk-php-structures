<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PENDING_VERIFICATION'|'VERIFIED'|'VERIFICATION_FAILED'|'DELIVERED'|'DELIVERY_FAILED' $Status
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property string|null $Message
 */
class InventoryNotificationDeliveryStatus extends Shape
{
    /**
     * @param array{
     *     Status: 'PENDING_VERIFICATION'|'VERIFIED'|'VERIFICATION_FAILED'|'DELIVERED'|'DELIVERY_FAILED',
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null,
     *     Message?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
