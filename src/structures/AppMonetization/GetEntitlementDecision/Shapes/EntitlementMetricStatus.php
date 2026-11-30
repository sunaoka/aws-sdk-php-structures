<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetEntitlementDecision\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $metricId
 * @property int $usedQuantity
 * @property int $includedQuantity
 * @property int $remainingQuantity
 */
class EntitlementMetricStatus extends Shape
{
    /**
     * @param array{
     *     metricId: string,
     *     usedQuantity: int,
     *     includedQuantity: int,
     *     remainingQuantity: int
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
