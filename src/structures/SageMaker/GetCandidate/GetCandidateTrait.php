<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetCandidate;

trait GetCandidateTrait
{
    /**
     * @param GetCandidateRequest $args
     * @return GetCandidateResponse
     */
    public function getCandidate(GetCandidateRequest $args)
    {
        $result = parent::getCandidate($args->toArray());
        return new GetCandidateResponse($result->toArray());
    }
}
