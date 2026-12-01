<?php

namespace Sunaoka\Aws\Structures\DLM\UpdateLifecyclePolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CopyInterval|null $CopyInterval
 * @property list<CrossRegionCopyTarget>|null $Destinations
 */
class CrossRegionCopyConfiguration extends Shape
{
    /**
     * @param array{
     *     CopyInterval?: CopyInterval|null,
     *     Destinations?: list<CrossRegionCopyTarget>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
