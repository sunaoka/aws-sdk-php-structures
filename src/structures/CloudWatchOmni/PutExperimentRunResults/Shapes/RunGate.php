<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property RunMetric $metric
 * @property GateBound|null $bound
 */
class RunGate extends Shape
{
    /**
     * @param array{
     *     metric: RunMetric,
     *     bound?: GateBound|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
