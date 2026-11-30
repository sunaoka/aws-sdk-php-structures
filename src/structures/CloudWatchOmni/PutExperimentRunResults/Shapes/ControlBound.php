<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double $minDelta
 * @property 'ABSOLUTE'|'RATIO' $mode
 */
class ControlBound extends Shape
{
    /**
     * @param array{
     *     minDelta: double,
     *     mode: 'ABSOLUTE'|'RATIO'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
