<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateExperiment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DatasetExperimentConfig|null $dataset
 */
class ExperimentConfig extends Shape
{
    /**
     * @param array{dataset?: DatasetExperimentConfig|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
