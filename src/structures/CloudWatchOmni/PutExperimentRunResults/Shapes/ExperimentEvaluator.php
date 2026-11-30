<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $evaluatorId
 * @property 'NUMERIC'|'CATEGORICAL'|null $ratingScale
 * @property 'HIGHER_IS_BETTER'|'LOWER_IS_BETTER'|null $scoreDirection
 */
class ExperimentEvaluator extends Shape
{
    /**
     * @param array{
     *     evaluatorId: string,
     *     ratingScale?: 'NUMERIC'|'CATEGORICAL'|null,
     *     scoreDirection?: 'HIGHER_IS_BETTER'|'LOWER_IS_BETTER'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
