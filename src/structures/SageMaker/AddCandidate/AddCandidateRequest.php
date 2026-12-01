<?php

namespace Sunaoka\Aws\Structures\SageMaker\AddCandidate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $LeaderboardArn
 * @property string|null $DisplayName
 * @property array<string, string>|null $Labels
 * @property Shapes\LeaderboardCandidateConfig $CandidateConfig
 * @property list<Shapes\LeaderboardEvaluationResult> $EvaluationResults
 * @property string|null $ClientToken
 */
class AddCandidateRequest extends Request
{
    /**
     * @param array{
     *     LeaderboardArn: string,
     *     DisplayName?: string|null,
     *     Labels?: array<string, string>|null,
     *     CandidateConfig: Shapes\LeaderboardCandidateConfig,
     *     EvaluationResults: list<Shapes\LeaderboardEvaluationResult>,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
