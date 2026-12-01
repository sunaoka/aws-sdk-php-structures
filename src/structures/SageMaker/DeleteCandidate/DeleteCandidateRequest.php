<?php

namespace Sunaoka\Aws\Structures\SageMaker\DeleteCandidate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $LeaderboardArn
 * @property string $CandidateId
 */
class DeleteCandidateRequest extends Request
{
    /**
     * @param array{
     *     LeaderboardArn: string,
     *     CandidateId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
