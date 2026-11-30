<?php

namespace Sunaoka\Aws\Structures\Acm\PutInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ESSENTIALS'|'PRO'|null $Tier
 * @property \Aws\Api\DateTimeResult $EffectiveAt
 */
class InventoryTierScheduledChange extends Shape
{
    /**
     * @param array{
     *     Tier?: 'ESSENTIALS'|'PRO'|null,
     *     EffectiveAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
