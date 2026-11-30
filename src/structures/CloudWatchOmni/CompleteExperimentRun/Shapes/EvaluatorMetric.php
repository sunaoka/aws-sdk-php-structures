<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $evaluatorId
 * @property double|null $average
 * @property double|null $min
 * @property double|null $max
 * @property array<string, int>|null $labelCounts
 * @property int|null $scoredCount
 * @property int|null $passedCount
 */
class EvaluatorMetric extends Shape
{
    /**
     * @param array{
     *     evaluatorId: string,
     *     average?: double|null,
     *     min?: double|null,
     *     max?: double|null,
     *     labelCounts?: array<string, int>|null,
     *     scoredCount?: int|null,
     *     passedCount?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
