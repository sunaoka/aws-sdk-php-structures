<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $firstValue
 * @property int<0, max>|null $absentMinutes
 */
class MetricSignalOnset extends Shape
{
    /**
     * @param array{
     *     firstValue?: double|null,
     *     absentMinutes?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
