<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult|null $After
 * @property \Aws\Api\DateTimeResult|null $Before
 */
class InventoryTimeRange extends Shape
{
    /**
     * @param array{
     *     After?: \Aws\Api\DateTimeResult|null,
     *     Before?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
