<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryInsights\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Value
 * @property int $Count
 * @property int|null $MinDays
 * @property int|null $MaxDays
 */
class InventoryAggregateGroup extends Shape
{
    /**
     * @param array{
     *     Value?: string|null,
     *     Count: int,
     *     MinDays?: int|null,
     *     MaxDays?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
