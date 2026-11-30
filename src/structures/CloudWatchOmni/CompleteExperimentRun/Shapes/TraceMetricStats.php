<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MODEL_CALLS'|'TOOL_CALLS'|'INPUT_TOKENS'|'OUTPUT_TOKENS'|'TURN_LATENCY_MS'|'FAILED' $name
 * @property int<1, max> $version
 * @property int<0, max> $count
 * @property double|null $mean
 * @property double|null $p50
 * @property double|null $p90
 */
class TraceMetricStats extends Shape
{
    /**
     * @param array{
     *     name: 'MODEL_CALLS'|'TOOL_CALLS'|'INPUT_TOKENS'|'OUTPUT_TOKENS'|'TURN_LATENCY_MS'|'FAILED',
     *     version: int<1, max>,
     *     count: int<0, max>,
     *     mean?: double|null,
     *     p50?: double|null,
     *     p90?: double|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
