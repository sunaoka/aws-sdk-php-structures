<?php

namespace Sunaoka\Aws\Structures\Deadline\CreateFleet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property RegionSelectionConfiguration|null $regionSelection
 */
class MultiRegionConfiguration extends Shape
{
    /**
     * @param array{regionSelection?: RegionSelectionConfiguration|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
