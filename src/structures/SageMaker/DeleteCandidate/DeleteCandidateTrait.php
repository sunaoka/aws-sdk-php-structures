<?php

namespace Sunaoka\Aws\Structures\SageMaker\DeleteCandidate;

trait DeleteCandidateTrait
{
    /**
     * @param DeleteCandidateRequest $args
     * @return DeleteCandidateResponse
     */
    public function deleteCandidate(DeleteCandidateRequest $args)
    {
        $result = parent::deleteCandidate($args->toArray());
        return new DeleteCandidateResponse($result->toArray());
    }
}
