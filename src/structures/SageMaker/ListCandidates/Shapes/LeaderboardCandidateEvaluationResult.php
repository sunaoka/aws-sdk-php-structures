<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListCandidates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CriterionName
 * @property array<string, double>|null $Metrics
 * @property string|null $SourceId
 * @property \Aws\Api\DateTimeResult|null $RecordedAt
 */
class LeaderboardCandidateEvaluationResult extends Shape
{
    /**
     * @param array{
     *     CriterionName?: string|null,
     *     Metrics?: array<string, double>|null,
     *     SourceId?: string|null,
     *     RecordedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
