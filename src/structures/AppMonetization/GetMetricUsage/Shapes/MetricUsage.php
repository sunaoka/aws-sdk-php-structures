<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetMetricUsage\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $metricId
 * @property string $quantity
 */
class MetricUsage extends Shape
{
    /**
     * @param array{
     *     metricId: string,
     *     quantity: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
