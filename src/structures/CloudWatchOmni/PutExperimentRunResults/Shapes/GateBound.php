<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $min
 * @property double|null $max
 * @property ControlBound|null $vsControl
 */
class GateBound extends Shape
{
    /**
     * @param array{
     *     min?: double|null,
     *     max?: double|null,
     *     vsControl?: ControlBound|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
