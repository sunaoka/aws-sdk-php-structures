<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $evaluatorId
 * @property int $count
 */
class EvaluatorCount extends Shape
{
    /**
     * @param array{
     *     evaluatorId: string,
     *     count: int
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
