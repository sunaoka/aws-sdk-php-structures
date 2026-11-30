<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property MetricSignalLoss|null $signalLoss
 * @property MetricSignalOnset|null $signalOnset
 * @property MetricCountDrop|null $countDrop
 */
class MetricEvidenceDetails extends Shape
{
    /**
     * @param array{
     *     signalLoss?: MetricSignalLoss|null,
     *     signalOnset?: MetricSignalOnset|null,
     *     countDrop?: MetricCountDrop|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
