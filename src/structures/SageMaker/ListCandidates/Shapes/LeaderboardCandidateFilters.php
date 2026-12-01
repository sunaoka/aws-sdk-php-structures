<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListCandidates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DatasetArn
 * @property string|null $EvalCriteriaArn
 */
class LeaderboardCandidateFilters extends Shape
{
    /**
     * @param array{
     *     DatasetArn?: string|null,
     *     EvalCriteriaArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
