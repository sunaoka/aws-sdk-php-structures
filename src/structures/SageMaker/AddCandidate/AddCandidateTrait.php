<?php

namespace Sunaoka\Aws\Structures\SageMaker\AddCandidate;

trait AddCandidateTrait
{
    /**
     * @param AddCandidateRequest $args
     * @return AddCandidateResponse
     */
    public function addCandidate(AddCandidateRequest $args)
    {
        $result = parent::addCandidate($args->toArray());
        return new AddCandidateResponse($result->toArray());
    }
}
