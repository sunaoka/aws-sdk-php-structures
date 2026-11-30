<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ESSENTIALS'|'PRO' $Tier
 * @property 'PENDING'|'ACTIVE' $Status
 * @property InventoryTierScheduledChange|null $ScheduledChange
 */
class InventoryTierConfiguration extends Shape
{
    /**
     * @param array{
     *     Tier: 'ESSENTIALS'|'PRO',
     *     Status: 'PENDING'|'ACTIVE',
     *     ScheduledChange?: InventoryTierScheduledChange|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
