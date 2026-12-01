<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListCandidates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CandidateId
 * @property string|null $DisplayName
 * @property array<string, string>|null $Labels
 * @property LeaderboardCandidateConfig|null $CandidateConfig
 * @property list<LeaderboardCandidateEvaluationResult>|null $EvaluationResults
 */
class LeaderboardCandidateSummary extends Shape
{
    /**
     * @param array{
     *     CandidateId?: string|null,
     *     DisplayName?: string|null,
     *     Labels?: array<string, string>|null,
     *     CandidateConfig?: LeaderboardCandidateConfig|null,
     *     EvaluationResults?: list<LeaderboardCandidateEvaluationResult>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
