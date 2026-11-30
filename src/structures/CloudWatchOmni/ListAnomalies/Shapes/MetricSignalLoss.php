<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult|null $lastReportedAt
 * @property int<0, max>|null $missingMinutes
 * @property double|null $lastValue
 */
class MetricSignalLoss extends Shape
{
    /**
     * @param array{
     *     lastReportedAt?: \Aws\Api\DateTimeResult|null,
     *     missingMinutes?: int<0, max>|null,
     *     lastValue?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
