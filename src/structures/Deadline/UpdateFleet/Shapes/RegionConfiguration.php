<?php

namespace Sunaoka\Aws\Structures\Deadline\UpdateFleet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $region
 */
class RegionConfiguration extends Shape
{
    /**
     * @param array{region: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
