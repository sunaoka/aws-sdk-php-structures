<?php

namespace Sunaoka\Aws\Structures\Deadline\UpdateFleet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<RegionConfiguration> $regions
 */
class RegionSelectionConfiguration extends Shape
{
    /**
     * @param array{regions: list<RegionConfiguration>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
