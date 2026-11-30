<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $evaluatorId
 */
class EvaluatorRef extends Shape
{
    /**
     * @param array{evaluatorId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
