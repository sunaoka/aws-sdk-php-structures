<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property TargetConfig|null $target
 * @property string|null $runId
 * @property LatestPassedFilter|null $latestPassed
 */
class ControlSource extends Shape
{
    /**
     * @param array{
     *     target?: TargetConfig|null,
     *     runId?: string|null,
     *     latestPassed?: LatestPassedFilter|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
