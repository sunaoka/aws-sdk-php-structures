<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetCandidate;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $CandidateId
 * @property string|null $LeaderboardArn
 * @property string|null $DisplayName
 * @property array<string, string>|null $Labels
 * @property Shapes\LeaderboardCandidateConfig|null $CandidateConfig
 * @property list<Shapes\LeaderboardEvaluationResult>|null $EvaluationResults
 * @property \Aws\Api\DateTimeResult|null $CreationTime
 * @property \Aws\Api\DateTimeResult|null $LastModifiedTime
 */
class GetCandidateResponse extends Response
{
}
