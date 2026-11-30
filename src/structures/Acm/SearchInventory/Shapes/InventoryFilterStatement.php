<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<InventoryFilterStatement>|null $And
 * @property list<InventoryFilterStatement>|null $Or
 * @property InventoryFilterStatement|null $Not
 * @property InventoryFilterPredicate|null $Filter
 */
class InventoryFilterStatement extends Shape
{
    /**
     * @param array{
     *     And?: list<InventoryFilterStatement>|null,
     *     Or?: list<InventoryFilterStatement>|null,
     *     Not?: InventoryFilterStatement|null,
     *     Filter?: InventoryFilterPredicate|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
